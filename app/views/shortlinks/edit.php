<!-- FILE: /app/views/shortlinks/edit.php -->
<div class="shortlinks-edit">
    <h1>Edit Short Link</h1>

    <div class="card">
        <form method="POST" action="/shortlinks/<?php echo $link['id']; ?>/edit">
            <?php echo CSRF::field(); ?>

            <div class="form-group">
                <label>Shortcode</label>
                <input type="text" value="<?php echo htmlspecialchars($link['shortcode']); ?>" readonly>
                <small class="form-help">Shortcode cannot be changed after creation</small>
            </div>

            <div class="form-group">
                <label for="title">Link Title *</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($link['title']); ?>" required>
            </div>

            <div class="form-group">
                <label for="destination_url">Destination URL *</label>
                <input type="url" id="destination_url" name="destination_url" value="<?php echo htmlspecialchars($link['destination_url']); ?>" required>
            </div>

            <div class="form-group">
                <label for="campaign_id">Campaign (optional)</label>
                <select id="campaign_id" name="campaign_id">
                    <option value="">-- Select Campaign --</option>
                    <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?php echo $campaign['id']; ?>" <?php echo $link['campaign_id'] == $campaign['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($campaign['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" value="1" <?php echo $link['is_active'] ? 'checked' : ''; ?>>
                    Active
                </label>
                <small class="form-help">Inactive links will not redirect</small>
            </div>

            <div class="form-group">
                <label for="expires_at">Expires At (optional)</label>
                <input type="datetime-local" id="expires_at" name="expires_at"
                       value="<?php echo $link['expires_at'] ? date('Y-m-d\TH:i', strtotime($link['expires_at'])) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="max_clicks">Max Clicks (optional)</label>
                <input type="number" id="max_clicks" name="max_clicks" min="1" value="<?php echo $link['max_clicks']; ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Short Link</button>
                <a href="/shortlinks" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin'))): ?>
        <hr style="margin: 2rem 0;">
        <form method="POST" action="/shortlinks/<?php echo $link['id']; ?>/delete" onsubmit="return confirm('Are you sure you want to delete this short link?');">
            <?php echo CSRF::field(); ?>
            <button type="submit" class="btn btn-secondary">Delete Short Link</button>
        </form>
        <?php endif; ?>
    </div>
</div>
