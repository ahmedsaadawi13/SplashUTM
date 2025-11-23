<!-- FILE: /app/views/campaigns/edit.php -->
<div class="campaigns-edit">
    <h1>Edit Campaign</h1>

    <div class="card">
        <form method="POST" action="/campaigns/<?php echo $campaign['id']; ?>/edit">
            <?php echo CSRF::field(); ?>

            <div class="form-group">
                <label for="name">Campaign Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($campaign['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($campaign['description']); ?></textarea>
            </div>

            <h3>Default UTM Parameters</h3>

            <div class="form-group">
                <label for="default_utm_source">UTM Source *</label>
                <input type="text" id="default_utm_source" name="default_utm_source" value="<?php echo htmlspecialchars($campaign['default_utm_source']); ?>" required>
            </div>

            <div class="form-group">
                <label for="default_utm_medium">UTM Medium *</label>
                <input type="text" id="default_utm_medium" name="default_utm_medium" value="<?php echo htmlspecialchars($campaign['default_utm_medium']); ?>" required>
            </div>

            <div class="form-group">
                <label for="default_utm_campaign">UTM Campaign *</label>
                <input type="text" id="default_utm_campaign" name="default_utm_campaign" value="<?php echo htmlspecialchars($campaign['default_utm_campaign']); ?>" required>
            </div>

            <div class="form-group">
                <label for="default_utm_term">UTM Term (optional)</label>
                <input type="text" id="default_utm_term" name="default_utm_term" value="<?php echo htmlspecialchars($campaign['default_utm_term']); ?>">
            </div>

            <div class="form-group">
                <label for="default_utm_content">UTM Content (optional)</label>
                <input type="text" id="default_utm_content" name="default_utm_content" value="<?php echo htmlspecialchars($campaign['default_utm_content']); ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Campaign</button>
                <a href="/campaigns" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin'))): ?>
        <hr style="margin: 2rem 0;">
        <form method="POST" action="/campaigns/<?php echo $campaign['id']; ?>/delete" onsubmit="return confirm('Are you sure you want to delete this campaign?');">
            <?php echo CSRF::field(); ?>
            <button type="submit" class="btn btn-secondary">Delete Campaign</button>
        </form>
        <?php endif; ?>
    </div>
</div>
