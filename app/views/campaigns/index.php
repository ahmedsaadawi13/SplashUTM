<!-- FILE: /app/views/campaigns/index.php -->
<div class="campaigns-page">
    <div class="page-header">
        <h1>Campaigns</h1>
        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin', 'marketer'))): ?>
        <a href="/campaigns/create" class="btn btn-primary">Create Campaign</a>
        <?php endif; ?>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($campaigns)): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Source/Medium/Campaign</th>
                    <th>Links</th>
                    <th>Clicks</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($campaigns as $campaign): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($campaign['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($campaign['description'] ?: '-'); ?></td>
                    <td>
                        <?php echo htmlspecialchars($campaign['default_utm_source']); ?> /
                        <?php echo htmlspecialchars($campaign['default_utm_medium']); ?> /
                        <?php echo htmlspecialchars($campaign['default_utm_campaign']); ?>
                    </td>
                    <td><?php echo number_format($campaign['link_count']); ?></td>
                    <td><?php echo number_format($campaign['click_count']); ?></td>
                    <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($campaign['created_at']))); ?></td>
                    <td>
                        <a href="/analytics/campaign/<?php echo $campaign['id']; ?>" class="btn btn-sm">Stats</a>
                        <?php if (in_array($user['role'], array('platform_admin', 'tenant_admin', 'marketer'))): ?>
                        <a href="/campaigns/<?php echo $campaign['id']; ?>/edit" class="btn btn-sm">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($paginator->hasPages()): ?>
        <div class="pagination-wrapper">
            <?php echo $paginator->render('/campaigns'); ?>
        </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="card">
        <p class="text-muted">No campaigns yet. Create your first campaign to get started!</p>
    </div>
    <?php endif; ?>
</div>
