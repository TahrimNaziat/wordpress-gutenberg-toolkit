// Tests the registration and control callbacks with WP API doubles, not the browser editor.
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');
const path = require('node:path');
let registration;
const wp = {
    element: { createElement: (type, props, ...children) => ({ type, props, children }) },
    blockEditor: { InspectorControls: 'InspectorControls', useBlockProps: (props) => props },
    components: { PanelBody: 'PanelBody', TextControl: 'TextControl', TextareaControl: 'TextareaControl', SelectControl: 'SelectControl' },
    i18n: { __: (s) => s },
    blocks: { registerBlockType: (name, settings) => { registration = { name, settings }; } }
};
vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../blocks/notice/index.js'), 'utf8'), { window: { wp } });
const metadata = require('../blocks/notice/block.json');
assert.equal(registration.name, metadata.name);
assert.equal(registration.settings.save(), null);
console.log('PASS: metadata name and dynamic save');
const attributes = Object.fromEntries(Object.entries(metadata.attributes).map(([key, value]) => [key, value.default]));
let changes = {};
const tree = registration.settings.edit({ attributes, setAttributes: (next) => { changes = { ...changes, ...next }; } });
function find(node, label) {
    if (!node || typeof node !== 'object') return undefined;
    if (node.props?.label === label) return node;
    for (const child of node.children || []) { const match = find(child, label); if (match) return match; }
}
find(tree, 'Notice heading').props.onChange('Edited heading');
find(tree, 'Heading level').props.onChange('4');
find(tree, 'Notice type').props.onChange('success');
assert.equal(changes.heading, 'Edited heading');
assert.equal(changes.level, 4);
assert.equal(changes.variant, 'success');
console.log('PASS: editor controls update expected attributes');
