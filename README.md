# pimcore-object-layout-grid-bundle
This bundle will enable defining custom grid layout fields on a Pimcore DataObject.

# Installing the package via composer

This bundle is easily installed via composer: `composer require torqit/pimcore-object-layout-grid-bundle`

# Steps to create a grid layout on a DataObject:

1. Open a DataObject class
2. Add a grid field to your class (found under layouts).
3. Setup and define the base field info, endpoint to retrieve data from, and column information.

# Permissions

A custom report grid shows its data only to users who may view the object and with whom the custom report is shared (shared globally, with the user or one of their roles). Admins and users with the `reports_config` permission see every report. Users without access get a 403 instead of the rows.

An API grid calls your endpoint with `objectId` and `gridLayoutFieldName`. The endpoint must check that the current user may view that object before returning data.

# License

This bundle is licensed under the Pimcore Open Core License (POCL)
and is intended for use with Pimcore Platform 2025.1 and newer.

See LICENSE.md for full license text.

