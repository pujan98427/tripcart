import type { ExtractPropTypes, PropType } from 'vue'

export const iframeProps = {
    width: {
        type: String,
        default: '100%',
    },
    maxHeight: {
        type: String,
        default: 'none',
    },
    height: {
        type: String,
        default: 'auto',
    },
    inheritStyles: {
        type: Boolean,
        default: true,
    },
    styles: {
        type: Array as PropType<string[]>,
        default: () => [],
    },
    importFiles: {
        type: Array as PropType<string[]>,
        default: () => [],
    },
};

export type BCIframeProps = ExtractPropTypes<typeof iframeProps>