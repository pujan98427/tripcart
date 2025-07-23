import EditorJS from "@editorjs/editorjs";
// import DOMPurify from "dompurify";

// Define an object mapping block types to their corresponding dynamic import functions
const blocksUsed = {
    header: () => import("@editorjs/header"),
    delimiter: () => import("@editorjs/delimiter"),
    link: () => import("@editorjs/link"),
    // RawTool: async () => {
    //     const RawTool = await import("@editorjs/raw");
    //     return {
    //         default: class CustomRawTool extends RawTool.default {
    //             render() {
    //                 const wrapper = document.createElement("div");
    
    //                 const rawHTML = this.data?.html || this.data?.text || "";
    
    //                 // Sanitize HTML before rendering
    //                 const sanitizedHTML = DOMPurify.sanitize(rawHTML, {
    //                     // USE_PROFILES: { html: true } // allow only safe HTML
    //                     FORBID_TAGS: ["script", "object", "meta"],
    //                     FORBID_ATTR: ["onerror", "onclick", "onload"],
    //                     ADD_TAGS: ["iframe"],
    //                     ADD_ATTR: ["src", "width", "height", "frameborder", "allowfullscreen", "allow"]
    //                 });
    
    //                 wrapper.innerHTML = sanitizedHTML;
    
    //                 return wrapper;
    //             }
    
    //             save(blockContent) {
    //                 return {
    //                     html: blockContent.innerHTML
    //                 };
    //             }
    
    //             validate(savedData) {
    //                 return typeof savedData?.html === "string" && savedData.html.trim() !== "";
    //             }
    //         }
    //     };
    // },
    RawTool: async () => {
        const RawTool = await import("@editorjs/raw");
        return {
            default: class CustomRawTool extends RawTool.default {
                render() {
                    const wrapper = document.createElement("div");
                    const htmlContent = this.data.html || this.data.text || "";
                    
                    // Insert HTML content
                    wrapper.innerHTML = htmlContent;
                    
                    // Store scripts for later execution after user interaction
                    const scripts = wrapper.querySelectorAll("script");
                    const scriptData = [];
                    
                    scripts.forEach(oldScript => {
                        const scriptInfo = {
                            attributes: {},
                            content: oldScript.textContent
                        };
                        
                        // Store all attributes
                        Array.from(oldScript.attributes).forEach(attr => {
                            scriptInfo.attributes[attr.name] = attr.value;
                        });
                        
                        scriptData.push(scriptInfo);
                        
                        // Remove the original script to prevent double loading
                        oldScript.remove();
                    });
                    
                    // Execute scripts after page load and user interaction
                    if (scriptData.length > 0) {
                        executeScriptsAfterInteraction(scriptData, wrapper);
                    }
                    
                    return wrapper;
                }
            }
        };
    },
    quote: async () => {
        const Quote = await import("@editorjs/quote");
        return {
            default: class CustomEditorJSQuote extends Quote.default {
                render() {
                    this.element = Quote.default.prototype.render.call(this);

                    if (!this.data?.caption) {
                        this.element.removeChild(this.element.lastChild);
                    }

                    return this.element;
                }
            },
        };
    },
    table: () => import("@editorjs/table"),
    checklist: () => import("@editorjs/checklist"),
    image: () => import("./editorjs/GalleryImage"),
    nestedList: () => import("@editorjs/nested-list"),
    list: () => import("./editorjs/CustomEditorList.js"),
    embed: async () => {
        const Embed = await import("@editorjs/embed");
        return {
            default: class CustomEditorJSEmbed extends Embed.default {
                render() {
                    this.element = Embed.default.prototype.render.call(this);

                    if (!this.data.caption) {
                        this.element.removeChild(this.element.lastChild);
                    }

                    return this.element;
                }
            },
        };
    },
    customForm: () => import("./editorjs/CustomForm"),
    customerReview: () => import("./editorjs/CustomerReview"),
    reusableBlock: () => import("./editorjs/ReusableBlock"),
    marker: () => import("@editorjs/marker"),
    alert: () => import("editorjs-alert"),
    iframe: () => import("@hammaadhrasheedh/editorjs-iframe"),
};

// Getting tools in formatted way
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
            result[blockName] = getModuleValues(module, blockName);
        }
    }

    return result;
}

// Function to execute scripts after page load and user interaction
function executeScriptsAfterInteraction(scriptData, wrapper) {
    let scriptsExecuted = false;
    let pageLoaded = false;
    
    // Check if page is loaded
    if (document.readyState === "complete") {
        pageLoaded = true;
    } else {
        window.addEventListener("load", () => {
            pageLoaded = true;
            checkAndExecuteScripts();
        });
    }
    
    // Function to check conditions and execute scripts
    function checkAndExecuteScripts() {
        if (pageLoaded && scriptsExecuted) {
            return;
        }
        
        if (pageLoaded && !scriptsExecuted) {
            // Execute all stored scripts
            scriptData.forEach(scriptInfo => {
                const newScript = document.createElement("script");
                
                // Set all attributes
                Object.keys(scriptInfo.attributes).forEach(attrName => {
                    newScript.setAttribute(attrName, scriptInfo.attributes[attrName]);
                });
                
                // Set script content
                newScript.textContent = scriptInfo.content;
                
                // Append to wrapper to execute
                wrapper.appendChild(newScript);
            });
            
            scriptsExecuted = true;
        }
    }
    
    // Event listeners for user interaction
    const interactionEvents = ["mousedown", "mousemove", "keypress", "scroll", "touchstart", "click"];
    
    interactionEvents.forEach(eventType => {
        document.addEventListener(eventType, () => {
            if (!scriptsExecuted) {
                scriptsExecuted = true;
                checkAndExecuteScripts();
            }
        }, { once: true, passive: true });
    });
    
    // Initial check
    checkAndExecuteScripts();
}

// Function to initialize the EditorJS instance
async function initializeEditor(blocks = {}) {
    let dataBlock = {};

    if (Object.keys(blocks).length === 0) {
        const blocksData = document.getElementById("blocks").value || "{}";
        dataBlock = JSON.parse(blocksData.replace("&quot;", "") || "{}");
    } else {
        dataBlock = JSON.parse(blocks);
    }

    // Get the different block types used in the overall editor
    const blockTypes = dataBlock.blocks.map((block) => block.type);

    // Get only unique block types from used components
    const uniqueBlockTypes = [...new Set(blockTypes)];

    // Get the used tools dynamically in required format
    const tools = await getBlockConfig(uniqueBlockTypes);

    window.editor = new EditorJS({
        holder: "editorjs",
        readOnly: true,
        data: dataBlock,
        tools: tools,
    });
}

// Make it accessible globally
window.reInitializeEditor = initializeEditor;
