@props([
'title' => 'Overview',
'content' => ''
])
<style>
</style>
<h2 class="text-5xl mb-4">{{$title}}</h2>
<div class="space-y-4">
    <x-editor-description :content="$content" />
</div>