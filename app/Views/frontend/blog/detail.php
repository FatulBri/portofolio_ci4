<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>">Blog</a></li>
                <li class="breadcrumb-item active"><?= esc($blog['judul']) ?></li>
            </ol>
        </nav>

        <article class="card">
            <?php if ($blog['thumbnail']): ?>
                <img src="<?= base_url('uploads/blog/' . urlencode($blog['thumbnail'])) ?>" 
                     class="card-img-top" 
                     alt="<?= esc($blog['judul']) ?>"
                     style="max-height: 400px; object-fit: cover;">
            <?php endif; ?>

            <div class="card-body">
                <span class="badge bg-primary mb-2"><?= esc($blog['kategori']) ?></span>
                <h1 class="card-title"><?= esc($blog['judul']) ?></h1>
                
                <div class="text-muted mb-4">
                    <i class="bi bi-calendar"></i> <?= date('d F Y', strtotime($blog['created_at'])) ?>
                    <i class="bi bi-eye ms-3"></i> <?= number_format($blog['views_count']) ?> views
                </div>

                <div class="blog-content">
                    <?= $blog['formatted_konten'] ?>
                </div>

                <div class="mt-4">
                    <a href="<?= base_url('blog') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Blog
                    </a>
                </div>
            </div>
        </article>
    </div>
</div>

<style>
.blog-content {
    line-height: 1.8;
    font-size: 1.1rem;
}
.blog-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}
.blog-content ul, .blog-content ol {
    margin-bottom: 1.5rem;
    padding-left: 2rem;
}
.blog-content li {
    margin-bottom: 0.5rem;
}
.blog-content ul li {
    list-style-type: disc;
}
.blog-content ol li {
    list-style-type: decimal;
}
</style>
<?= $this->endSection() ?>
