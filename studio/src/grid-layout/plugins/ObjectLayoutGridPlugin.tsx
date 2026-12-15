import { type AbstractModule, container, type IAbstractPlugin } from "@pimcore/studio-ui-bundle";
import { serviceIds } from "@pimcore/studio-ui-bundle/app";
import {
    type AbstractObjectLayoutDefinition,
    DynamicTypeObjectLayoutAbstract,
    type DynamicTypeObjectLayoutRegistry,
} from "@pimcore/studio-ui-bundle/modules/element";
import React from "react";
import { GridLayoutComponent } from "../components/GridLayoutComponent";

class DynamicTypeObjectLayoutGrid extends DynamicTypeObjectLayoutAbstract {
    readonly id = "grid";

    getObjectLayoutComponent(props: AbstractObjectLayoutDefinition): React.ReactElement<AbstractObjectLayoutDefinition> {
        return <GridLayoutComponent { ...props } />;
    }
}

const GridLayoutModule: AbstractModule = {
    onInit(): void {
        const layoutRegistry = container.get<DynamicTypeObjectLayoutRegistry>(
            serviceIds["DynamicTypes/ObjectLayoutRegistry"],
        );
        layoutRegistry.registerDynamicType(new DynamicTypeObjectLayoutGrid());
    },
};

export const ObjectLayoutGridPlugin: IAbstractPlugin = {
    name: "ObjectLayoutGridPlugin",

    onStartup({ moduleSystem }) {
        moduleSystem.registerModule(GridLayoutModule);
    },
};
