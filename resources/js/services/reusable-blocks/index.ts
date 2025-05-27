import Api from "@/services/Api";

export async function getReusableBlocks(filter)
{
    return await Api().get("/reusable-blocks",{params:filter});
}
export async function deleteReusableBlock(slug) {
    return await Api().delete(`/reusable-blocks/${slug}`);
}

export async function deleteSelectedReusableBlock(blockSlug) {
    return await Api().post("/delete-selected-reusable-blocks", {
        reusable_blocks_slugs: blockSlug,
    });
}

export async function cloneReusableBlock(slug) {
    return await Api().post("/reusable-block/clone", { slug });
}

