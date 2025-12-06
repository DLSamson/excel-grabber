<table>
    <tbody>
        <tr>
            {foreach $rows as $row}
                {foreach $row as $cell}
                    <td>{$cell}</td>
                {/foreach}
            {/foreach}
        </tr>
    </tbody>
</table>