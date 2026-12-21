<style>
.blog-page{--blog-green:#174f32;--blog-accent:#77b638;--blog-ink:#20332a;--blog-muted:#69776f;--blog-line:#e5ece7;max-width:1240px;margin:0 auto;padding:38px 20px 70px;color:var(--blog-ink);font-family:inherit}
.blog-hero{padding:clamp(28px,5vw,54px);border-radius:22px;background:linear-gradient(125deg,#123c29,#216b43);color:#fff;margin-bottom:30px}
.blog-eyebrow{margin:0 0 8px;color:#c9e8a7;font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
.blog-hero h1{margin:0 0 10px;color:#fff;font-size:clamp(30px,4.5vw,48px);font-weight:800;line-height:1.15}
.blog-hero p{max-width:760px;margin:0;color:rgb(255 255 255 / 82%);font-size:16px}
.blog-category-nav{display:flex;flex-wrap:wrap;gap:9px;margin:0 0 30px;padding:0;list-style:none}
.blog-category-nav a{display:inline-flex;gap:7px;align-items:center;padding:8px 13px;border:1px solid var(--blog-line);border-radius:99px;color:var(--blog-green);background:#fff;font-size:13px;font-weight:650;text-decoration:none;transition:.2s ease}
.blog-category-nav a:hover,.blog-category-nav a.is-active{border-color:var(--blog-green);color:#fff;background:var(--blog-green)}
.blog-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}
.blog-card{height:100%;overflow:hidden;border:1px solid var(--blog-line);border-radius:16px;background:#fff;box-shadow:0 7px 24px rgb(20 60 38 / 5%);transition:transform .2s ease,box-shadow .2s ease}
.blog-card:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgb(20 60 38 / 11%)}
.blog-card-image{display:block;aspect-ratio:16/9;overflow:hidden;background:#eef4ed}
.blog-card-image img{width:100%;height:100%;object-fit:cover;transition:transform .35s ease}
.blog-card:hover .blog-card-image img{transform:scale(1.035)}
.blog-card-placeholder{display:grid;width:100%;height:100%;place-items:center;color:#7c9a83;font-size:32px}
.blog-card-body{padding:21px}
.blog-meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px 13px;margin-bottom:11px;color:var(--blog-muted);font-size:12px}
.blog-tags{display:flex;flex-wrap:wrap;gap:6px}
.blog-tags a,.blog-tags span{padding:4px 8px;border-radius:99px;color:#315b3e;background:#eff7e9;font-size:11px;font-weight:700;text-decoration:none}
.blog-card h2{margin:0 0 9px;color:var(--blog-green);font-size:20px;font-weight:750;line-height:1.35}
.blog-card h2 a{color:inherit;text-decoration:none}
.blog-card h2 a:hover{color:#43813e}
.blog-card-excerpt{margin:0;color:var(--blog-muted);font-size:14px;line-height:1.7}
.blog-read-more{display:inline-flex;gap:8px;align-items:center;margin-top:16px;color:var(--blog-green);font-size:13px;font-weight:750;text-decoration:none}
.blog-empty{padding:55px 20px;border:1px dashed #ccd9ce;border-radius:16px;color:var(--blog-muted);text-align:center}
.blog-pagination{margin-top:30px}
.blog-pagination nav{display:flex;justify-content:center}
.blog-pagination .pagination{gap:5px}
.blog-pagination .page-link{border-color:var(--blog-line);border-radius:7px!important;color:var(--blog-green)}
.blog-pagination .active .page-link{border-color:var(--blog-green);background:var(--blog-green)}
.blog-article{max-width:900px;margin:0 auto}
.blog-breadcrumb{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 20px;color:var(--blog-muted);font-size:13px}
.blog-breadcrumb a{color:var(--blog-green);text-decoration:none}
.blog-article-header h1{margin:10px 0 15px;color:var(--blog-green);font-size:clamp(30px,4.5vw,48px);font-weight:800;line-height:1.17;letter-spacing:-.02em}
.blog-article-excerpt{margin:0 0 22px;color:#54645a;font-size:18px;line-height:1.7}
.blog-cover{width:100%;max-height:560px;margin:8px 0 30px;border-radius:18px;object-fit:cover}
.blog-body{color:#35453b;font-size:16px;line-height:1.9;overflow-wrap:anywhere}
.blog-body h2,.blog-body h3,.blog-body h4{margin:1.7em 0 .6em;color:var(--blog-green);font-weight:750;line-height:1.3}
.blog-body p{margin:0 0 1.15em}
.blog-body img{max-width:100%;height:auto;border-radius:10px}
.blog-body a{color:#287044;text-decoration:underline}
.blog-body blockquote{margin:1.5em 0;padding:14px 20px;border-left:4px solid var(--blog-accent);background:#f4f8f1;color:#4d6253}
.blog-body table{width:100%;margin:1em 0;border-collapse:collapse}
.blog-body th,.blog-body td{padding:9px;border:1px solid var(--blog-line);text-align:left}
.blog-related{margin-top:58px;padding-top:28px;border-top:1px solid var(--blog-line)}
.blog-related h2{margin:0 0 20px;color:var(--blog-green);font-size:24px;font-weight:800}
.blog-share-line{margin:30px 0;border:0;border-top:1px solid var(--blog-line)}
@media(max-width:950px){.blog-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:620px){.blog-page{padding:22px 14px 48px}.blog-grid{grid-template-columns:1fr;gap:15px}.blog-hero{border-radius:16px}.blog-card-body{padding:18px}.blog-article-excerpt{font-size:16px}}
</style>
