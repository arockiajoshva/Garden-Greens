<?php include 'db.php'; ?>
<?php include 'includes/header.php'; ?>

<main style="padding: 20px;">
    <div class="card" style="background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #1b4332; margin: 0;"><i class="fas fa-user-graduate"></i> Registered Students</h2>
            <span style="background: #eef7f0; color: #2d6a4f; padding: 6px 14px; border-radius: 20px; font-weight: 600;">
                <?php
                $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
                $count_res = mysqli_fetch_assoc($count_query);
                echo "Total: " . ($count_res['total'] ?? 0);
                ?>
            </span>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="background: #f8faf9; border-bottom: 2px solid #e0e0e0; color: #2f3a34;">
                        <th style="padding: 12px;">ID</th>
                        <th style="padding: 12px;">Student ID</th>
                        <th style="padding: 12px;">Full Name</th>
                        <th style="padding: 12px;">Mobile Number</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Registered On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px;"><?= $row['id'] ?></td>
                                <td style="padding: 12px; font-weight: 600; color: #1b4332;"><?= htmlspecialchars($row['student_id'] ?? '—') ?></td>
                                <td style="padding: 12px; font-weight: 600;"><?= htmlspecialchars($row['full_name'] ?? '—') ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($row['mobile'] ?? '—') ?></td>
                                <td style="padding: 12px;"><?= htmlspecialchars($row['email'] ?? '—') ?></td>
                                <td style="padding: 12px;">
                                    <span style="padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; background: <?= ($row['status'] ?? 'active') === 'active' ? '#d8f3dc; color: #1b4332;' : '#ffebee; color: #c62828;' ?>">
                                        <?= ucfirst(htmlspecialchars($row['status'] ?? 'active')) ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; color: #666;"><?= date('d/m/Y h:i A', strtotime($row['created_at'])) ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" style="padding: 20px; text-align: center; color: #888;">No registered students found in database.</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

</div> <!-- End of main-content -->
</body>
</html>
