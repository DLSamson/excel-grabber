<table>
    <tbody>
        <tr>
            <?php foreach ($rows ?? [] as $row): ?>
                <?php foreach ($row as $cell): ?>
                    <td><?= $cell ?></td>
                <?php endforeach ?>
            <?php endforeach ?>
        </tr>
    </tbody>
</table>
