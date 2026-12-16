import js from "@eslint/js";
import globals from "globals";

export default [
  { ignores: ["node_modules/", "vendor/", "dist/", "build/"] },
  js.configs.recommended,
  {
    files: ["client/**/*.js"],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: "script",
      globals: {
        ...globals.browser,
        QRCode: "readonly",
      },
    },
    rules: {
      "no-unused-vars": "warn",
      "no-var": "warn",
      "prefer-const": "warn",
      eqeqeq: "error",
    },
  },
];
