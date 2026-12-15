import { defineConfig } from "@rsbuild/core";
import { pluginReact } from "@rsbuild/plugin-react";
import { pluginModuleFederation } from "@module-federation/rsbuild-plugin";
import { pluginGenerateEntrypoints } from "@pimcore/studio-ui-bundle/rsbuild/plugins";
import { createDynamicRemote } from "@pimcore/studio-ui-bundle/rsbuild/utils";
import path from "path";
import fs from "fs";
import packages from "./package.json";

const buildName = process.env.NODE_ENV === "development" ? "development" : "production";
const buildPath = path.resolve(__dirname, "..", "src", "Resources", "public", "build", buildName);

if (!fs.existsSync(buildPath)) {
    fs.mkdirSync(buildPath, { recursive: true });
}

export default defineConfig({
    mode: buildName,
    server: {
        port: 3035,
    },
    dev: {
        client: {
            host: "localhost",
            port: 3035,
            protocol: "ws",
        },
    },
    source: {
        entry: {
            main: "./src/main.ts",
        },
        decorators: {
            version: "legacy",
        },
    },
    output: {
        manifest: true,
        assetPrefix: `/bundles/objectlayoutgrid/build/${buildName}`,
        cleanDistPath: true,
        distPath: buildPath,
    },
    tools: {
        bundlerChain: (chain) => {
            chain.output.uniqueName("torq_object_layout_grid_bundle");
        },
    },
    plugins: [
        pluginGenerateEntrypoints(),
        pluginReact(),
        pluginModuleFederation({
            name: "torq_object_layout_grid_bundle",
            filename: "static/js/remoteEntry.js",
            exposes: {
                ".": "./src/main.ts",
            },
            dts: false,
            remotes: {
                "@pimcore/studio-ui-bundle": createDynamicRemote("pimcore_studio_ui_bundle"),
            },
            shared: {
                ...packages.dependencies,
                react: {
                    singleton: true,
                    eager: true,
                    requiredVersion: false,
                },
                "react-dom": {
                    singleton: true,
                    eager: true,
                    requiredVersion: false,
                },
                antd: {
                    singleton: true,
                    requiredVersion: false,
                },
            },
        }),
    ],
});
