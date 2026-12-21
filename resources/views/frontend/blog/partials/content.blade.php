@php
    $postHtml = (string) ($post->content ?? '');
    $postHtml = preg_replace('/<\s*(script|style|iframe|object|embed|form|base|meta|link)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $postHtml);
    $postHtml = preg_replace('/<\s*\/?\s*(script|style|iframe|object|embed|form|base|meta|link)\b[^>]*>/is', '', $postHtml);
    $postHtml = preg_replace('/\s+on[a-z0-9_-]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $postHtml);
    $postHtml = preg_replace('/\s+(href|src|srcset|xlink:href)\s*=\s*("|\')\s*(javascript|data)\s*:[^"\']*\2/i', '', $postHtml);
    $postHtml = preg_replace('/\s+(href|src|srcset|xlink:href)\s*=\s*(javascript|data)\s*:[^\s>]*/i', '', $postHtml);
    $postAllowedTags = '<p><br><strong><b><em><i><u><s><ul><ol><li><blockquote><h2><h3><h4><h5><a><span><div><img><figure><figcaption><hr><table><thead><tbody><tr><th><td><sub><sup><code><pre>';
    $safePostHtml = strip_tags($postHtml, $postAllowedTags);
@endphp
<div class="blog-body">{!! $safePostHtml !!}</div>
