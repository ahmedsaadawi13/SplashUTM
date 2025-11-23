<!-- FILE: /app/views/dashboard/index.php -->
<div class="dashboard">
    <h1>Dashboard</h1>

    <?php if ($subscription): ?>
    <div class="subscription-info">
        <div class="info-card">
            <h3>Current Plan: <?php echo htmlspecialchars($subscription['plan_name']); ?></h3>
            <p>Status: <span class="badge badge-<?php echo $subscription['status'] === 'active' ? 'success' : 'warning'; ?>">
                <?php echo htmlspecialchars($subscription['status']); ?>
            </span></p>
            <?php if ($usage): ?>
            <p>Links: <?php echo $usage['links_count']; ?> / <?php echo $subscription['max_links']; ?></p>
            <p>Clicks this month: <?php echo $usage['clicks_this_month']; ?> / <?php echo $subscription['max_clicks_per_month']; ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo number_format($globalStats['total_clicks']); ?></div>
            <div class="stat-label">Total Clicks (30 days)</div>
        </div>

        <div class="stat-card">
            <div class="stat-value"><?php echo number_format($globalStats['unique_clicks']); ?></div>
            <div class="stat-label">Unique Clicks</div>
        </div>

        <div class="stat-card">
            <div class="stat-value"><?php echo number_format($globalStats['total_links']); ?></div>
            <div class="stat-label">Active Links</div>
        </div>

        <div class="stat-card">
            <div class="stat-value"><?php echo number_format($globalStats['total_campaigns']); ?></div>
            <div class="stat-label">Campaigns</div>
        </div>
    </div>

    <div class="dashboard-row">
        <div class="dashboard-col-6">
            <div class="card">
                <h3>Top Campaigns</h3>
                <?php if (!empty($topCampaigns)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Clicks</th>
                            <th>Unique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topCampaigns as $campaign): ?>
                        <tr>
                            <td><a href="/analytics/campaign/<?php echo $campaign['id']; ?>">
                                <?php echo htmlspecialchars($campaign['name']); ?>
                            </a></td>
                            <td><?php echo number_format($campaign['clicks']); ?></td>
                            <td><?php echo number_format($campaign['unique_clicks']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No campaigns yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="dashboard-col-6">
            <div class="card">
                <h3>Top Links</h3>
                <?php if (!empty($topLinks)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Link</th>
                            <th>Clicks</th>
                            <th>Unique</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topLinks as $link): ?>
                        <tr>
                            <td><a href="/analytics/link/<?php echo $link['id']; ?>">
                                <?php echo htmlspecialchars($link['title']); ?>
                            </a></td>
                            <td><?php echo number_format($link['clicks']); ?></td>
                            <td><?php echo number_format($link['unique_clicks']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No links yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="dashboard-row">
        <div class="dashboard-col-6">
            <div class="card">
                <h3>Device Breakdown</h3>
                <?php if (!empty($deviceBreakdown)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Device</th>
                            <th>Clicks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deviceBreakdown as $device): ?>
                        <tr>
                            <td><?php echo htmlspecialchars(ucfirst($device['device_type'])); ?></td>
                            <td><?php echo number_format($device['clicks']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No click data yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="dashboard-col-6">
            <div class="card">
                <h3>Top Countries</h3>
                <?php if (!empty($countryBreakdown)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Country</th>
                            <th>Clicks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($countryBreakdown as $country): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($country['country_code']); ?></td>
                            <td><?php echo number_format($country['clicks']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p class="text-muted">No click data yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Recent Clicks</h3>
        <?php if (!empty($recentClicks)): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Link</th>
                    <th>Campaign</th>
                    <th>Source</th>
                    <th>Device</th>
                    <th>Country</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentClicks as $click): ?>
                <tr>
                    <td><?php echo htmlspecialchars($click['clicked_at']); ?></td>
                    <td><?php echo htmlspecialchars($click['shortcode']); ?></td>
                    <td><?php echo htmlspecialchars($click['campaign_name'] ?: '-'); ?></td>
                    <td><?php echo htmlspecialchars($click['utm_source'] ?: '-'); ?></td>
                    <td><?php echo htmlspecialchars($click['device_type']); ?></td>
                    <td><?php echo htmlspecialchars($click['country_code'] ?: '-'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p class="text-muted">No clicks yet.</p>
        <?php endif; ?>
    </div>
</div>
