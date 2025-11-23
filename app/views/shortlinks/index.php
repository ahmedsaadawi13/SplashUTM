<!-- FILE: /app/views/shortlinks/index.php -->
<div class="shortlinks-page">
    <div class="page-header">
        <h1>Short Links</h1>
        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin', 'marketer'))): ?>
        <a href="/shortlinks/create" class="btn btn-primary">Create Short Link</a>
        <?php endif; ?>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="filters">
        <form method="GET" action="/shortlinks">
            <label for="campaign_id">Filter by Campaign:</label>
            <select id="campaign_id" name="campaign_id" onchange="this.form.submit()">
                <option value="">All Campaigns</option>
                <?php foreach ($campaigns as $campaign): ?>
                <option value="<?php echo $campaign['id']; ?>" <?php echo $selectedCampaign == $campaign['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($campaign['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if (!empty($links)): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Shortcode</th>
                    <th>Title</th>
                    <th>Destination</th>
                    <th>Campaign</th>
                    <th>Clicks</th>
                    <th>Unique</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($links as $link): ?>
                <tr>
                    <td><code><?php echo htmlspecialchars($link['shortcode']); ?></code></td>
                    <td><strong><?php echo htmlspecialchars($link['title']); ?></strong></td>
                    <td class="url-column"><?php echo htmlspecialchars(substr($link['destination_url'], 0, 50)); ?>...</td>
                    <td><?php echo htmlspecialchars($link['campaign_name'] ?: '-'); ?></td>
                    <td><?php echo number_format($link['click_count']); ?></td>
                    <td><?php echo number_format($link['unique_clicks']); ?></td>
                    <td>
                        <?php if ($link['is_active']): ?>
                        <span class="badge badge-success">Active</span>
                        <?php else: ?>
                        <span class="badge badge-danger">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/analytics/link/<?php echo $link['id']; ?>" class="btn btn-sm">Stats</a>
                        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin', 'marketer'))): ?>
                        <a href="/shortlinks/<?php echo $link['id']; ?>/edit" class="btn btn-sm">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($paginator->hasPages()): ?>
        <div class="pagination-wrapper">
            <?php echo $paginator->render('/shortlinks'); ?>
        </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card">
        <p class="text-muted">No short links yet. Create your first short link to get started!</p>
    </div>
    <?php endif; ?>
</div>
