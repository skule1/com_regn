// if (isset($_POST["csvfil"])) {


<form id="csvForm">
    <input type="file" id="csvFile" accept=".csv">
    <button type="submit">Upload</button>
</form>
<pre id="output"></pre>


<?php

$model = $this->getModel('budsjett');
echo 'csvfile<br>';
$data1 = $model->getsaldodata();


// Path to your CSV file
$csvFile = 'e:\a\databudsj.csv';
$a = [];
// Open the file for reading
if (($handle = fopen($csvFile, 'r')) !== false) {

    // Read the header row (optional)
    $header = fgetcsv($handle);

    // Read each remaining line in CSV file
    while (($row = fgetcsv($handle, 1000, ',')) !== false) {
        // Combine header with row values (optional)
        $data = array_combine($header, $row);
        $a[] = $data;
        // Print each row as an associative array
        print_r($data);

    }
    for ($i = 0; $i < count($data1); $i++) {
        $data1[$i]["budsjett"] = $a[$i]["budsjett"];

    }
    $model->updateBudsjett($data1);
    // Close the file
    fclose($handle);
} else {
    echo "Error: Unable to open the file.";
}














// $model = $this->getModel('budsjett');
// echo 'csvfile<br>';
// $data = $model->getsaldodata();
// for ($i = 0; $i < count($data); $i++) $data[$i]["belop"]=str_replace('.', ',' , $data[$i]["belop"]); $r=[];
//     $r["ar"]='ar' ; $r["periode"]='periode' ; $r["kto"]='kto' ; $r["belop"]='belop' ; $r["budsjett"]='budsjett' ;
//     array_unshift($data, $r); $dt=json_encode($data); // $data=[ // ['Name', 'Email' , 'Age' ], //
//     ['Alice', 'alice@example.com' , 25], // ['Bob', 'bob@example.com' , 30], // ['Charlie', 'charlie@example.com' , 35]
//     // ]; // Set headers to tell browser to download the file // header('Content-Type: text/csv; charset=utf-8'); //
//     header('Content-Disposition: attachment; filename=data.csv'); // // Open output stream //
//     $output=fopen('e:\a\data.csv', 'w' ); // // Write each row to the CSV // foreach ($data as $row) { //
//     fputcsv($output, $row); // } // // Close the output stream // fclose($output); // } ?>


















    <form id="csvForm">
        <input type="file" id="csvFile" accept=".csv">
        <button type="submit">Upload</button>
    </form>
    <pre id="output"></pre>



    <form action="" method="POST">
        <table>
            <tr>
                <td><input type="submit" id="csvfil" name="csvfil" value="CSV-eksport"></td>
            </tr>
        </table>
    </form>











    <!-- 



<script>
document.getElementById('csvForm').addEventListener('submit', function(e) {
    e.preventDefault(); // prevent form from submitting

    const fileInput = document.getElementById('csvFile');
    const file = fileInput.files[0];

    if (!file) {
        alert("Please select a CSV file first.");
        return;
    }

    const reader = new FileReader();

    reader.onload = function(e) {
        const text = e.target.result;
        document.getElementById('output').textContent = text;
    };

    reader.onerror = function(e) {
        alert("Error reading file");
    };

    reader.readAsText(file); // reads the file as text
});
</script> -->



    <!-- 
<button id="save">Save CSV to Folder</button>

<script>
document.getElementById('save').addEventListener('click', async () => {
  try {
    // Ask user to choose where to save
    const handle = await window.showSaveFilePicker({
      suggestedName: 'data.csv',
      types: [{
        description: 'CSV Files',
        accept: {'text/csv': ['.csv']},
      }],
    });

    const writable = await handle.createWritable();
    const csvData = "Name,Age,City\nAlice,30,New York\nBob,25,London";
  // const csvData = < ?php echo $data ?>
    await writable.write(csvData);
    await writable.close();

    alert('CSV saved successfully!');
  } catch (err) {
    console.error(err);
  }
});
</script>
 -->



    <button id="save">Save CSV to Folder</button>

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
                const csvData = <?php echo $dt ?>;
                await writable.write(csvData);
                await writable.close();

                alert('CSV saved successfully!');
            } catch (err) {
                console.error(err);
            }
        });
    </script>