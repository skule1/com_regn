<?php
// Path to your CSV file

$model = $this->getModel('budsjett');

$regnskapsar = $model->regnskapsar();
$data = $model->getsaldodata($regnskapsar);
$data1 = json_encode($data[1]);

$folderPath = 'e:/a'; // Specify your folder path here
$files = scandir($folderPath);
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'csv') {
        $csvFile = $folderPath . '/' . $file;
        break;
    }
}

hent_csv();
echo "<br>";
lagre_csv($data);


function hent_csv()
{
    if (isset($_GET['csvFile'])) {
        $fileTmpPath = $_GET['csvFile'];
        $fileName = basename($fileTmpPath);

        // Optional: move the file to a folder
        $uploadDir = 'e:\\a\\';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $destPath = $uploadDir . $fileName;
        move_uploaded_file($fileTmpPath, $destPath);

        // Read CSV
        $csvData = [];
        if (($handle = fopen($destPath, "r")) !== false) {
            while (($row = fgetcsv($handle, 1000, ";")) !== false) {
                $csvData[] = $row;
            }
            fclose($handle);
        }

        // Display CSV data
        echo "<pre>";
        print_r($csvData);
        echo "</pre>";

    } else {
        ?>
        <form action="" method="get" enctype="multipart/form-data">
            <label for="csvFile">Velg CSV-fil:</label>
            <input type="file" name="csvFile" id="csvFile" accept=".csv">
            <button type="submit">Last opp CSV-fil</button>
        </form>
        <?php

    }

}








function lagre_csv($data)
{
    // Your function implementation here

    $data2 = json_encode($data);
    ?>


    <button id="save">Lagre CSV-fil</button>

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
                const c = <?php echo $data2; ?>;
                console.log("c :", c);
                let d = "ar, periode, kto, belop, budsjett\n";
                c.forEach(element =>
                    d += element.ar + ',' + element.periode + ',' + element.kto + ',' + element.belop + ',' + element.budsjett + '\n'
                );

                console.log("d :", d);
                const csvData = d;
                console.log(csvData);
                await writable.write(d);
                await writable.close();

                alert('CSV saved successfully!');
            } catch (err) {
                console.error(err);
            }
        });
    </script>

    <?php
}
