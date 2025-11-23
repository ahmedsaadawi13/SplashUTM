<!-- FILE: /app/views/utm/builder.php -->
<div class="utm-builder">
    <h1>UTM Builder</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="/utm/builder">
            <?php echo CSRF::field(); ?>

            <div class="form-group">
                <label for="campaign_id">Load from Campaign (optional)</label>
                <select id="campaign_id" name="campaign_id" onchange="loadCampaignDefaults(this.value)">
                    <option value="">-- Select Campaign --</option>
                    <?php foreach ($campaigns as $campaign): ?>
                    <option value="<?php echo $campaign['id']; ?>">
                        <?php echo htmlspecialchars($campaign['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="base_url">Website URL *</label>
                <input type="url" id="base_url" name="base_url" required placeholder="https://example.com/page" value="<?php echo isset($_POST['base_url']) ? htmlspecialchars($_POST['base_url']) : ''; ?>">
            </div>

            <h3>UTM Parameters</h3>

            <div class="form-group">
                <label for="utm_source">Campaign Source *</label>
                <input type="text" id="utm_source" name="utm_source" required placeholder="google" value="<?php echo isset($utmParams['utm_source']) ? htmlspecialchars($utmParams['utm_source']) : ''; ?>">
                <small class="form-help">Identify the advertiser, site, publication, etc. (e.g. google, newsletter)</small>
            </div>

            <div class="form-group">
                <label for="utm_medium">Campaign Medium *</label>
                <input type="text" id="utm_medium" name="utm_medium" required placeholder="cpc" value="<?php echo isset($utmParams['utm_medium']) ? htmlspecialchars($utmParams['utm_medium']) : ''; ?>">
                <small class="form-help">The advertising or marketing medium (e.g. cpc, email, social)</small>
            </div>

            <div class="form-group">
                <label for="utm_campaign">Campaign Name *</label>
                <input type="text" id="utm_campaign" name="utm_campaign" required placeholder="summer_sale" value="<?php echo isset($utmParams['utm_campaign']) ? htmlspecialchars($utmParams['utm_campaign']) : ''; ?>">
                <small class="form-help">The individual campaign name, slogan, promo code, etc.</small>
            </div>

            <div class="form-group">
                <label for="utm_term">Campaign Term (optional)</label>
                <input type="text" id="utm_term" name="utm_term" placeholder="running+shoes" value="<?php echo isset($utmParams['utm_term']) ? htmlspecialchars($utmParams['utm_term']) : ''; ?>">
                <small class="form-help">Identify paid search keywords</small>
            </div>

            <div class="form-group">
                <label for="utm_content">Campaign Content (optional)</label>
                <input type="text" id="utm_content" name="utm_content" placeholder="textlink" value="<?php echo isset($utmParams['utm_content']) ? htmlspecialchars($utmParams['utm_content']) : ''; ?>">
                <small class="form-help">Use to differentiate ads or links that point to the same URL</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Generate URL</button>
            </div>
        </form>
    </div>

    <?php if ($generatedUrl): ?>
    <div class="card generated-url-section">
        <h3>Generated URL</h3>
        <div class="generated-url">
            <input type="text" id="generated_url" value="<?php echo htmlspecialchars($generatedUrl); ?>" readonly>
            <button onclick="copyToClipboard()" class="btn btn-secondary">Copy</button>
        </div>

        <form method="POST" action="/shortlinks/create" style="margin-top: 20px;">
            <?php echo CSRF::field(); ?>
            <input type="hidden" name="destination_url" value="<?php echo htmlspecialchars($generatedUrl); ?>">
            <input type="hidden" name="title" value="Link from UTM Builder">
            <button type="submit" class="btn btn-success">Create Short Link from this URL</button>
        </form>
    </div>
    <?php endif; ?>
</div>

<script>
function copyToClipboard() {
    var input = document.getElementById('generated_url');
    input.select();
    document.execCommand('copy');
    alert('URL copied to clipboard!');
}

function loadCampaignDefaults(campaignId) {
    if (!campaignId) return;

    fetch('/utm/campaign/' + campaignId + '/defaults')
        .then(response => response.json())
        .then(data => {
            document.getElementById('utm_source').value = data.utm_source || '';
            document.getElementById('utm_medium').value = data.utm_medium || '';
            document.getElementById('utm_campaign').value = data.utm_campaign || '';
            document.getElementById('utm_term').value = data.utm_term || '';
            document.getElementById('utm_content').value = data.utm_content || '';
        });
}
</script>
