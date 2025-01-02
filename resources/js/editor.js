import EditorJS from "@editorjs/editorjs";

// Define an object mapping block types to their corresponding dynamic import functions
const blocksUsed = {
    header: () => import("@editorjs/header"),
    delimiter: () => import("@editorjs/delimiter"),
    link: () => import("@editorjs/link"),
    RawTool: () => import("@editorjs/raw"),
    quote: () => import("@editorjs/quote"),
    table: () => import("@editorjs/table"),
    checklist: () => import("@editorjs/checklist"),
    image: () => import("./editorjs/GalleryImage"),
    nestedList: () => import("@editorjs/nested-list"),
    list: () => import("@editorjs/nested-list"),
    embed: async () => {
        const Embed = await import("@editorjs/embed");
        return {
            default: class CustomEditorJSEmbed extends Embed.default {
                render() {
                    this.element = Embed.prototype.render.call(this);

                    if (!this.data.caption) {
                        this.element.removeChild(this.element.lastChild);
                    }

                    return this.element;
                }
            },
        };
    },
    customForm: () => import("./editorjs/CustomForm"),
    marker: () => import("@editorjs/marker"),
    alert: () => import("editorjs-alert"),
    iframe: () => import("@hammaadhrasheedh/editorjs-iframe"),
};

function getModuleValues(module, blockName) {
    let values = null;
    switch (blockName) {
        case "table":
            values = {
                class: module.default || module,
                inlineToolbar: true,
            };
            break;
        
        case "image":
            values = {
                class: module.default || module,
                config: { readOnly: true },
            };
            break;
        
        case "marker":
            values = {
                class: module.default || module,
                shortcut: "CMD+SHIFT+M",
            };
            break;
        
        case "list":
            values = {
                class: module.default || module,
                inlineToolbar: true,
                config: {
                    defaultStyle: "unordered",
                },
            };
            break;
        
        default:
            values = {
                class: module.default || module,
            };
            break;
    }
    return values;
}

// Function to fetch and configure tools dynamically based on the block names used in the editor
async function getBlockConfig(blockNames) {
    const result = {};
    for (const blockName of blockNames) {
        if (blocksUsed[blockName]) {
            // Import the componnets dynamically
            const module = await blocksUsed[blockName]();
            // result[blockName] = {
            //     class: module.default || module,
            //     config: null,
            // };
            result[blockName] = getModuleValues(module, blockName);
        }
    }
    
    return result;
}

// Function to initialize the EditorJS instance
async function initializeEditor(blocks = {}) {
    let dataBlock = {};
    
    if (Object.keys(blocks).length === 0) {
        const blocksData = document.getElementById("blocks").value || "{}";
        dataBlock = JSON.parse(blocksData.replace("&quot;", "") || "{}");
    } else {
        dataBlock = blocks;
    }

    const blockTypes = dataBlock.blocks.map((block) => block.type);
    
    const uniqueBlockTypes = [...new Set(blockTypes)];
    
    const tools = await getBlockConfig(uniqueBlockTypes);

    console.log(tools);


    window.editor = new EditorJS({
        holder: "editorjs",
        readOnly: true,
        data: dataBlock,
        tools: tools,
    });
}

// Make it accessible globally
window.reInitializeEditor = initializeEditor;
