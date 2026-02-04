<table>
    {foreach $rows as $row}
        <tr>
            {foreach $row as $cell}
                <td>{$cell|escape}</td>
            {/foreach}
        </tr>
    {/foreach}
</table>
