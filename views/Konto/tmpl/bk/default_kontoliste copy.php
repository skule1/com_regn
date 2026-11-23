<?php
  $db = JFactory::getDBO();
  $conf = new JConfig();
  $database = $conf->db;
  $hash = $conf->dbprefix;
  echo '<br><h3>Kontoliste ' . $mode1 . '</h3>';
  //echo 'kontoliste startet<br>';

  //if ($_SERVER["REQUEST_METHOD"] == "POST") {


  // if (isset($_GET['mode']))
  //  $mode1 = $_GET['mode'];
  //echo 'mode1: '.$mode1.'<br>';

  //   if ($mode == 'Resultat')
  //  Kontoliste($mode) ;


  //$mode1='';

  ?>

  <form method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    Rapport:

    <select id="dropdown2" name="mode" style="height:30px;" onchange="selectOption()">
      <!--option value="Resultat">Resultat</option>
    <option value="Balanse">Balanse</option>
    <option value="Kontantflyt">Kontantflyt</option-->
      <?php
      echo
        //'<option>Velg rapport</option>
    

        '<option  value="">Velg rapport</option>


    <option  value="Resultat"';
      if ($mode1 == "Resultat")
        echo ' selected';
      echo '>Resultat</option>

    <option  value="Balanse"';
      if ($mode1 == "Balanse")
        echo ' selected';
      echo '>Balanse</option>
 
    <option  values="Kontantflyt"';
      if ($mode1 == "Kontantflyt")
        echo ' selected';
      echo '>Kontantflyt</option>

    <option values="Dekningsbidrag"';
      if ($mode1 == "Dekningsbidrag")
        echo ' selected';
      echo '>Dekningsbidrag</option>

    <option values="Driftsresultatet"';
      if ($mode1 == "Driftsresultatet")
        echo ' selected';
      echo '>Driftsresultatet</option>

    <option values="Avanse"';
      if ($mode1 == "Avanse")
        echo ' selected';
      echo '>Avanse</option>
    
     </select>
   
     <br><br>
       </form>';


      ?>

      <div id="rr"></div>

      <?php
      //   function tt()
//{ 
      /*
          if (isset($_GET['Send'])) { //check if form was submitted
            $input = $_GET['1']; //get input text
            //echo "Success! You entered: " . $input . '<br>';
          }
    */
      //$link=databaseconnect();
      //$sql = 'SELECT * FROM  '.$hash.'regn_hist limit 10';
      //$sql = 'SELECT * FROM  #__regn_hist limit 10';
    
      $query = $db->getQuery(true);
      $query = 'select * from #__regn_firma';
      $db->setQuery((string) $query);
      $row = $db->loadAssoc();
      ;
      $regnskapsar = $row['regnskapsar'];

      //echo 'loadobjct: '.$row['regnskapsar'].'<br>';
      // const myObj = JSON.parse($row['konfig']);
      //$myJSON = json_decode($myObj);  
      //echo 'Regnskapsar: '.$myJSON.'<br>';
    
      $query = $db->getQuery(true);
      $query
        ->select('*')
        ->from('#__regn_kto')
        ->setLimit('20');
      $query = 'select * from #__regn_kto where ResBal="' . $mode1 . '" order by Ktonr;';
      //echo '$query1: '.$query.'<br>';
      $db->setQuery((string) $query);







      $hh = $GLOBALS["aa"];
      $GLOBALS["aa"] = 'aaaaaaaaaaaaaaaaaaaa';

      $regnskap = '
      <form action="" method="get" name="reg">
        <table id="e" border="0" cellspacing="1" cellpadding="1">
          <tr>
            <th style="text-align:right ; border-width:0px;" width="100">
              Ktonr
            </th>
            <th scope="col" style="text-align:right;  border-width:0px;" width="260">
              Navn
            </th>
            <th width="10" style="text-align:right; border-width:0px;">
              Linje
            </th>
            <th width="10" style="text-align:right; border-width:0px;">
              ResBal
            </th>';


      $messages = $db->loadObjectList();
      $query = 'select * from qo7sn_regn_resmal where BR="' . $mode1 . '" order by nr;';
      //   $query = 'select * from qo7sn_regn_resmal where BR="R" order by nr;';
      //  echo '$query2: ' . $query . '<br>';
    
      $db->setQuery((string) $query);
      $messages1 = $db->loadObjectList();
      echo '<table id="e" border="0" cellspacing="0" cellpadding="0">';
      if ($messages) {
        foreach ($messages as $message) {
          $gg1 = '
          <tr>
            <td align="right"><input type="text" onmousedown="logg(' . $message->Ktonr . ',' . $regnskapsar . ')" name="<?php echo $message->Ktonr ?>" id="<?php echo $message->Ktonr ?>" style="width:50px; border-width:0px;" value="<?php echo $message->Ktonr ?>" </td>
            <td align="left" style="padding: 0px 0px 0px 10px;"><input type="text" onchange="oppdater_kto(' . $message->Ktonr . ')" id="2<?php echo $message->Ktonr ?>" name=<?php echo $message->Navn ?>" style="width:300px; border-width:0px;" value="<?php echo $message->Navn ?>"></td>
            <td class="dropdown">
              <select style=" border-width:0px; background-color:white" name="nr" id="3<?php echo $message->Ktonr ?>" onchange="oppdater_kto(' . $message->Ktonr . ')" value="' . $message->rapportlinje . ')">';
          if ($messages1)
            foreach ($messages1 as $message1) {
              $gg1 = $gg1 . ' <option value="' . $message1->nr . '"';
              if ($message1->nr == $message->rapportlinje)
                $gg1 = $gg1 . ' selected';  //and $messages1->BR==$message->ResBal
              $gg1 = $gg1 . '>' . $message1->nr . ' ' . $message1->tekst . '</option>';
            }
          ;
          ?>;
          $gg1=$gg1.'</select')">
          </td>';

          echo $gg.$gg1;
          <!--td >
                     <select style=" border-width:0px;" name="kat" >
                     <option value="B">Balanse</option>  
                     <option value="R">Resultat</option>
                     <option value="L">Likviditet</option>
                          </select>
             </td>
               
       <!--td align ="right" style="padding: 0px 0px 0px 10px;"><input type="text" name="3" id="3" style="width:30px; border-width:0px;" onmousedown = "selectOption()" value="<?php echo $message->rapportlinje ?>"</td>
        <td align ="center" style="padding: 0px 0px 0px 10px;"><input type="text" name="4" id="4" style="width:30x; border-width:0px;" onmousedown ="test()" value="<?php echo $message->ResBal ?>"</td-->
          </tr>
          <?php
        }
      }
      /*
          echo '</table></form';








  if ($result = mysqli_query($link, $sql)) {
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_array($result)) {
              echo "<tr>";
              echo "<td>" . $row['ref'] . "</td>";
              echo "<td>" . $row['Bilagsart'] . "</td>";
              echo "<td>" . $row['Bilag'] . "</td>";
              echo "<td>" . $row['Dato'] . "</td>";
              echo "<td>" . $row['debet'] . "</td>";
              echo "<td>" . $row['kredit'] . "</td>";
              echo "<td>" . $row['belop'] . "</td>";
              echo "<td>" . $row['Tekst'] . "</td>";
              echo "</tr>";
          }
      }
  }
  */
      ?>
      <td> <input type="text" align="left" name="1" id="1" style=" width:50px;" onchange="neste(1)" />
      </td>
      <td> <input type="text" name="2" id="2" style="width:100px;" onchange="neste(2)" /></td>
      <td><input type="text" id="3" style=" width:100px;" onchange="neste(3)"> </td>
      <td><input type="text" id="4" style=" width:100px;" onchange="neste(4)"> </td>
      <td><input type="text" id="5" style=" width:100px;"> </td>
      </tr>
      <tr>
        <td colspan="5" align="right"><input type="Submit" name="Send" id="ok" value="Submit" style="width:100px;"
            onclick="this.disabled=0" ; />
        </td>
      </tr>
      </table>
  </form>

