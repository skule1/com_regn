<!-- 
wwww
<?php
// Path to your CSV file

$model = $this->getModel('budsjett');
echo 'csvfile<br>';
$regnskapsar = $model->regnskapsar();
$data = $model->getsaldodata($regnskapsar);
foreach ($data as $row) {
    print_r($row);
    echo '<br>';
}   
?>

<form><table>
    <tr>
        <th>År</th>
        <th>Periode</th>
        <th>Konto</th>
        <th>Beløp</th>
        <th>Budsjett</th>
    </tr>
    <?php foreach ($data as $row) : ?>
        <tr>
            <td><?php echo htmlspecialchars($row['ar']); ?></td>
            <td><?php echo htmlspecialchars($row['periode']); ?></td>
            <td><?php echo htmlspecialchars($row['kto']); ?></td>
            <td><?php echo htmlspecialchars($row['belop']); ?></td>
            <td><?php echo htmlspecialchars($row['budsjett']); ?></td>
        </tr>
    <?php endforeach; ?>
</table></form> 
<?php




















// $csvFile = 'e:\a\data.csv';
// $a = [];
// // Open the file for reading
// if (($handle = fopen($csvFile, 'r')) !== false) {

//     // Read the header row (optional)
//     $header = fgetcsv($handle);

//     // Read each remaining line in CSV file
//     while (($row = fgetcsv($handle, 1000, ',')) !== false) {
//         // Combine header with row values (optional)
//         $data = array_combine($header, $row);
//         $a[] = $data;
//         // Print each row as an associative array
//         print_r($data);
//         $a[] = $data;
//     }

//     // Close the file
//     fclose($handle);
// } else {
//     echo "Error: Unable to open the file.";
// }
?> -->













<!-- 


<form id="csvForm">
    <input type="file" id="csvFile" accept=".csv">
    <button type="submit">Last opp</button>
</form>
<pre id="output"></pre>



<button id="save">Lagre csv-fil til mappe</button>

<script>
    document.getElementById('save').addEventListener('click', async () => {
        try {
            // Ask user to choose where to save
            const handle = await window.showSaveFilePicker({
                suggestedName: 'data.csv',
                types: [{
                    description: 'CSV Files',
                    accept: { 'text/csv': ['.csv'] },
                }],
            });

            const writable = await handle.createWritable();
            const csvData = "Name,Age,City\nAlice,30,New York\nBob,25,London";
            await writable.write(csvData);
            await writable.close();

            alert('CSV saved successfully!');
        } catch (err) {
            console.error(err);
        }
    });
</script> -->