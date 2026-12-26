// Rebuild from the public ZIP with Node 24 in a disposable copy.
// Create package.json containing {"private":true,"type":"module"} and run
// npm install --ignore-scripts --save-dev webpack@5.114.4 webpack-cli@6.0.1 babel-loader@10.1.1 @babel/core@7.29.21 @babel/preset-react@7.29.17 @wordpress/dependency-extraction-webpack-plugin@8.0.1
// npx --no-install webpack --mode production
import { copyFileSync, mkdirSync } from 'node:fs';
import DependencyExtractionWebpackPlugin from '@wordpress/dependency-extraction-webpack-plugin';

const block = 'blocks/search-anything-anywhere';
mkdirSync(`build/${block}`, { recursive: true });
copyFileSync(`src/${block}/block.json`, `build/${block}/block.json`);

export default {
  entry: {
    'block-editor': './src/assets/js/block-editor.js',
    'search-anything-anywhere': './src/assets/js/search-anything-anywhere.js'
  },
  output: { path: `${import.meta.dirname}/build`, filename: '[name].js' },
  module: {
    rules: [
      {
        test: /block-editor\.js$/,
        loader: 'babel-loader',
        options: { presets: [['@babel/preset-react', { runtime: 'automatic' }]] }
      }
    ]
  },
  plugins: [new DependencyExtractionWebpackPlugin()]
};
