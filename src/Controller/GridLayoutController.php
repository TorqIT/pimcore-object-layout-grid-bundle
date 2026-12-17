<?php

declare(strict_types=1);

namespace TorqIT\ObjectLayoutGridBundle\Controller;

use Pimcore\Bundle\AdminBundle\Controller\AdminAbstractController;
use Pimcore\Bundle\CustomReportsBundle\Tool\Adapter\Sql;
use Pimcore\Bundle\CustomReportsBundle\Tool\Config;
use Pimcore\Model\DataObject;
use Pimcore\Model\DataObject\ClassDefinition;
use Pimcore\Model\DataObject\ClassDefinition\Layout;
use Pimcore\Model\DataObject\Concrete;
use Pimcore\Model\User;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use TorqIT\ObjectLayoutGridBundle\DataType\Layout\Grid;

class GridLayoutController extends AdminAbstractController
{
    #[Route("/get-report-data", name: "pimcore_bundle_objectlayoutgrid_customreport_getdata", methods: ["GET"])]
    public function getCustomReportDataForGridLayout(Request $request): JsonResponse
    {
        $user = $this->getPimcoreUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedHttpException();
        }

        $object = DataObject::getById($request->query->getInt('objectId'));
        if (!$object instanceof Concrete) {
            return $this->reportDataResponse(null, []);
        }

        if (!$object->isAllowed('view', $user)) {
            throw $this->createAccessDeniedHttpException();
        }

        $gridLayoutField = $this->findGridLayoutField($object, $request->query->getString('gridLayoutFieldName'));
        if (!$gridLayoutField || $gridLayoutField->getGridDataType() !== Grid::GRID_DATA_TYPE_CUSTOM_REPORT) {
            return $this->reportDataResponse($object->getId(), []);
        }

        $customReport = Config::getByName($gridLayoutField->getCustomReportName());
        if (!$customReport) {
            return $this->reportDataResponse($object->getId(), []);
        }

        if (!$this->isReportSharedWithUser($customReport, $user)) {
            throw $this->createAccessDeniedHttpException();
        }

        $adapter = Config::getAdapter($customReport->getDataSourceConfig(), $customReport);
        if (!$adapter instanceof Sql) {
            return $this->reportDataResponse($object->getId(), []);
        }

        $drilldownFilters = [];
        if ($gridLayoutField->customReportFilterByObjectId) {
            $drilldownFilters[$gridLayoutField->customReportFilterIndexName] = (string) $object->getId();
        }

        $data = $adapter->getData(null, null, null, null, null, null, $drilldownFilters)['data'];

        return $this->reportDataResponse($object->getId(), $data);
    }

    private function reportDataResponse(?int $objectId, array $data): JsonResponse
    {
        return $this->json(
            [
                "objectId" => $objectId,
                "data" => $data
            ]
        );
    }

    private function findGridLayoutField(Concrete $object, string $fieldName): ?Grid
    {
        if ($fieldName === '') {
            return null;
        }

        $classDefinition = ClassDefinition::getById($object->getClassId());
        if (!$classDefinition) {
            return null;
        }

        return $this->getGridLayoutFieldInClassDefinition($classDefinition->getLayoutDefinitions(), $fieldName);
    }

    /**
     * Same rules as Config::isUserAllowed(), which older Pimcore releases don't have.
     */
    private function isReportSharedWithUser(Config $customReport, User $user): bool
    {
        if ($user->isAdmin() || $customReport->getShareGlobally() || $user->isAllowed('reports_config')) {
            return true;
        }

        if (in_array($user->getId(), $customReport->getSharedUserIds(), true)) {
            return true;
        }

        return (bool) array_intersect($user->getRoles(), $customReport->getSharedRoleIds());
    }

    private function getGridLayoutFieldInClassDefinition(mixed $layout, string $fieldName): ?Grid
    {
        if (!$layout) {
            return null;
        }

        if ($layout instanceof Layout) {
            foreach ($layout->getChildren() as $child) {
                if ($result = $this->getGridLayoutFieldInClassDefinition($child, $fieldName)) {
                    return $result;
                }
            }
        }

        if ($layout instanceof Grid) {
            if ($layout->getName() === $fieldName) {
                return $layout;
            }
        }

        return null;
    }
}
