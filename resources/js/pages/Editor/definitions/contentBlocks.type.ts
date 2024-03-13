import { Component } from "vue/types/umd";

interface Blocks {
    name: string;
    identifier: string;
    component: Component;
}

type ContentBlocks = Array<Blocks>;

export type { ContentBlocks };
