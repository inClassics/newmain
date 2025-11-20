const path = require("path");
const TerserPlugin = require("terser-webpack-plugin");

const common = {
  mode: "production",
  devtool: "source-map",
  module: {
    rules: [
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: "babel-loader",
          options: { presets: ["@babel/preset-env"] },
        },
      },
    ],
  },
};

// 1) Front‐end bundle(s) remains minified
const siteConfig = {
  ...common,
  entry: {
    script: "./src/js/script.js",
  },
  output: {
    filename: "[name].min.js",
    path: path.resolve(__dirname, "custom/js"),
  },
  optimization: {
    minimize: true,
    minimizer: [
      new TerserPlugin({
        parallel: true,
        terserOptions: {
          format: { comments: false },
          compress: { drop_console: false },
        },
        extractComments: false,
      }),
    ],
  },
};

// 2) Admin bundle → un‐minified
// const adminConfig = {
//   ...common,
//   entry: {
//     admin: "./src/js/script_admin.js",
//   },
//   output: {
//     filename: "scripts.js",
//     path: path.resolve(__dirname, "assets/admin/js"),
//   },
//   // Disable all minimization here:
//   optimization: {
//     minimize: false,
//   },
// };

// module.exports = [siteConfig, adminConfig];

module.exports = [siteConfig];
