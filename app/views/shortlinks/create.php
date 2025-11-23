<!-- FILE: /app/views/shortlinks/create.php -->
<div class="shortlinks-create">
    <h1>Create Short Link</h1>

    <div class="card">
        <form method="POST" action="/shortlinks/create">
            <?php echo CSRF::field(); ?>

            <div class="form-group">
                <label for="title">Link Title *</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="destination_url">Destination URL *</label>
                <input type="url" id="destination_url" name="destination_url" required placeholder="https://example.com/page">
                <small class="form-help">The full URL where visitors will be redirected</small>
            </div>

            <div class="form-group">
                <label for="campaign_id">Campaign (optional)</label>
                <select id="campaign_id" name="campaign_id">
                    <option value="">-- Select Campaign --</option>
                    <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?php echo $campaign['id']; ?>">
                        <?php echo htmlspecialchars($campaign['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="custom_shortcode">Custom Shortcode (optional)</label>
                <input type="text" id="custom_shortcode" name="custom_shortcode" placeholder="mylink" pattern="[a-zA-Z0-9]{4,12}">
                <small class="form-help">4-12 alphanumeric characters. Leave blank for auto-generated.</small>
            </div>

            <div class="form-group">
                <label for="expires_at">Expires At (optional)</label>
                <input type="datetime-local" id="expires_at" name="expires_at">
            </div>

            <div class="form-group">
                <label for="max_clicks">Max Clicks (optional)</label>
                <input type="number" id="max_clicks" name="max_clicks" min="1" placeholder="Unlimited">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Short Link</button>
                <a href="/shortlinks" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
