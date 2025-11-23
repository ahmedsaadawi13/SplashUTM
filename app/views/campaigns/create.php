<!-- FILE: /app/views/campaigns/create.php -->
<div class="campaigns-create">
    <h1>Create Campaign</h1>

    <div class="card">
        <form method="POST" action="/campaigns/create">
            <?php echo CSRF::field(); ?>

            <div class="form-group">
                <label for="name">Campaign Name *</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>

            <h3>Default UTM Parameters</h3>

            <div class="form-group">
                <label for="default_utm_source">UTM Source *</label>
                <input type="text" id="default_utm_source" name="default_utm_source" required placeholder="e.g. google, facebook, newsletter">
            </div>

            <div class="form-group">
                <label for="default_utm_medium">UTM Medium *</label>
                <input type="text" id="default_utm_medium" name="default_utm_medium" required placeholder="e.g. cpc, email, social">
            </div>

            <div class="form-group">
                <label for="default_utm_campaign">UTM Campaign *</label>
                <input type="text" id="default_utm_campaign" name="default_utm_campaign" required placeholder="e.g. summer_sale, product_launch">
            </div>

            <div class="form-group">
                <label for="default_utm_term">UTM Term (optional)</label>
                <input type="text" id="default_utm_term" name="default_utm_term" placeholder="e.g. running+shoes">
            </div>

            <div class="form-group">
                <label for="default_utm_content">UTM Content (optional)</label>
                <input type="text" id="default_utm_content" name="default_utm_content" placeholder="e.g. textlink, banner">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Campaign</button>
                <a href="/campaigns" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
