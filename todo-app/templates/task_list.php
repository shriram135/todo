<div class="mt-3">
    <h4><?= ucfirst($category) ?> Tasks</h4>
    <ul>
        <?php while ($row = $result->fetch_assoc()): ?>
            <li>
                <form action="update_task.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="checkbox" 
                           name="status" 
                           value="1" 
                           <?= $row['status'] ? 'checked' : '' ?>
                           onchange="this.form.submit()">
                </form>
                <?= htmlspecialchars($row['title']) ?>
                <a href="delete_task.php?id=<?= $row['id'] ?>">❌</a>
            </li>
        <?php endwhile; ?>
    </ul>
</div>
