/* global wp */
(function (wp) {
    'use strict';
    const el = wp.element.createElement;
    const { InspectorControls, useBlockProps } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, SelectControl } = wp.components;
    const { __ } = wp.i18n;
    const t = (text) => __(text, 'gutenberg-notice-toolkit');
    const variants = [
        { label: t('Information'), value: 'info' },
        { label: t('Success'), value: 'success' },
        { label: t('Warning'), value: 'warning' }
    ];
    wp.blocks.registerBlockType('portfolio-toolkit/notice', {
        edit: function Edit({ attributes, setAttributes }) {
            const { heading, message, variant, level, linkLabel, linkUrl } = attributes;
            const safeVariant = variants.some((item) => item.value === variant) ? variant : 'info';
            const safeLevel = [2, 3, 4].includes(level) ? level : 2;
            const blockProps = useBlockProps({ className: 'gnt-notice gnt-notice--' + safeVariant });
            const field = (Component, key, label, extra = {}) => el(Component, {
                ...extra, label, value: attributes[key], onChange: (value) => setAttributes({ [key]: value })
            });
            return el('div', blockProps,
                el(InspectorControls, null,
                    el(PanelBody, { title: t('Notice settings') },
                        field(SelectControl, 'variant', t('Notice type'), { options: variants }),
                        el(SelectControl, {
                            label: t('Heading level'), value: String(safeLevel),
                            options: [2, 3, 4].map((n) => ({ label: 'H' + n, value: String(n) })),
                            onChange: (value) => setAttributes({ level: Number(value) })
                        }),
                        field(TextControl, 'linkLabel', t('Link label')),
                        field(TextControl, 'linkUrl', t('Link URL'), { type: 'url', help: t('Use an absolute HTTP or HTTPS URL.') })
                    )
                ),
                el('p', { className: 'gnt-notice__type' }, variants.find((item) => item.value === safeVariant).label),
                field(TextControl, 'heading', t('Notice heading')),
                field(TextareaControl, 'message', t('Notice message'), { rows: 4 }),
                linkLabel && linkUrl ? el('span', { className: 'gnt-notice__link' }, linkLabel) : null
            );
        },
        save: function () { return null; }
    });
})(window.wp);
