<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>school</title>
    <link rel="stylesheet" href="style.css">
</head>
<body onload="greet()">
    <div id="parent">

    
    <div id="second">
        <img src="image/download.png" id="logo" alt="" logo="">
    <h1 id="ambrose">Ambrose high school</h1> 
    <span id="v">Vision of Education</span>

    
        <h1 id="greeting"></h1>
        
       

    <form  method="post" action="">

     <?php
     error_reporting(E_ALL);

//      $test1 = (int)($_POST['test1'] ?? 0);
// $test2 = (int)($_POST['test2'] ?? 0);
// $exam  = (int)($_POST['exam'] ?? 0);
     
if(isset($_POST['submit'])){
    $studentname = $_POST['studentname'];
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $test1 = $_POST['test1'];
    $test2 = $_POST['test2'];
    $exam = $_POST['exam'];
    $total1 = $test1 + $test2 + $exam;
    $principalremarks = $_POST['principalremarks'];
    $teacherremarks = $_POST['teacherremarks'];

                 if ($total1 >= 70){
            $grade1 ="A" ;
            $remark1 = "Excellent";
           } elseif($total1 >= 60) {
            $grade1 = "B";
            $remark1 = "Very Good" ;
           } elseif($total1 >=50){
            $grade1 =  "C" ;
            $remark1 = "Good" ;
           } elseif ($total1 >=45){
            $grade1 = "D" ;
            $remark1 = "Fair" ;
           } elseif ($total1 >= 40){
            $grade1 = "E" ;
            $remark1= "Pass" ;
           } elseif ($total1 >=35) {
            $grade1 = "F" ;
            $remark1 = "Fail" ;
           } else {
            $grade1 = "Nil" ;
            $remark1 = "No result" ;
           } 

                $subject2 = $_POST['subject2'];
                $test3 =$_POST['test3'];                                                                           
                $test4 =$_POST['test4'];                                                                           
                $exam1 =$_POST['exam1'];                                                                           
                $total2  =$test3+$test4+$exam1;
       
            if($total2 >=70){
            $grade2 ="A" ;
            $remark2 = "Excellent";
           } elseif($total2 >= 60) {
            $grade2 = "B";
            $remark2 = "Very Good" ;
           } elseif($total2 >=50){
            $grade2 =  "C" ;
            $remark2 = "Good" ;
           } elseif ($total2 >=45){
            $grade2 = "D" ;
            $remark2 = "Fair" ;
           } elseif ($total2 >= 40){
            $grade2 = "E" ;
            $remark2 = "Pass" ;
              } elseif ($total1 >=35) {
            $grade2 = "F" ;
            $remark2 = "Fail" ;
           } else {
            $grade2 = "Nil" ;
            $remark2 = "No result" ;
           } 

                $subject3 = $_POST['subject3'];
                $test5 =$_POST['test5'];                                                                           
                $test6 =$_POST['test6'];                                                                           
                $exam3 =$_POST['exam3'];                                                                           
                $total3  =$test5+$test6+$exam3;
       
                 if($total3 >=70){
            $grade3 ="A" ;
            $remark3 = "Excellent";
           } elseif($total3 >= 60) {
            $grade3 = "B";
            $remark3 = "Very Good" ;
           } elseif($total3 >=50){
            $grade3 =  "C" ;
            $remark3 = "Good" ;
           } elseif ($total3 >=45){
            $grade3 = "D" ;
            $remark3 = "Fair" ;
           } elseif ($total3 >= 40){
            $grade3 = "E" ;
            $remark3 = "Pass" ;
                } elseif ($total1 >=35) {
            $grade3 = "F" ;
            $remark3 = "Fail" ;
           } else {
            $grade3 = "Nil" ;
            $remark3 = "No result" ;
           }                
                $subject4 = $_POST['subject4'];
                $test7 =$_POST['test7'];                                                                           
                $test8 =$_POST['test8'];                                                                           
                $exam4 =$_POST['exam4'];                                                                           
                $total4  =$test7 + $test8 + $exam4 ;
       
                 if($total4 >=70){
            $grade4 ="A" ;
            $remark4 = "Excellent";
           } elseif($total4 >= 60) {
            $grade4 = "B";
            $remark4 = "Very Good" ;
           } elseif($total4 >=50){
            $grade4 =  "C" ;
            $remark4 = "Good" ;
           } elseif ($total4 >=45){
            $grade4 = "D" ;
            $remark4  = "Fair" ;
           } elseif ($total4 >= 40){
            $grade4 = "E" ;
            $remark4 = "Pass" ;
              } elseif ($total1 >=35) {
            $grade4 = "F" ;
            $remark4 = "Fail" ;
           } else {
            $grade4 = "Nil" ;
            $remark4 = "No result" ;
           }                
                $subject5 = $_POST['subject5'];
                $test9 =$_POST['test9'];                                                                           
                $test10 =$_POST['test10'];                                                                           
                $exam5 =$_POST['exam5'];                                                                           
                $total5  = $test9 + $test10 + $exam5;
       
                 if($total5 >=70){
            $grade5 ="A" ;
            $remark5 = "Excellent";
           } elseif($total5 >= 60) {
            $grade5 = "B";
            $remark5 = "Very Good" ;
           } elseif($total5 >=50){
            $grade5 =  "C" ;
            $remark5 = "Good" ;
           } elseif ($total5 >=45){
            $grade5 = "D" ;
            $remark5 = "Fair" ;
           } elseif ($total5 >= 40){
            $grade5 = "E" ;
            $remark5 = "Pass" ;
                } elseif ($total1 >=35) {
            $grade5 = "F" ;
            $remark5 = "Fail" ;
           } else {
            $grade5 = "Nil" ;
            $remark5 = "No result" ;
           }   

                $subject6 = $_POST['subject6'];
                $test11 =$_POST['test11'];                                                                           
                $test12 =$_POST['test12'];                                                                           
                $exam6 =$_POST['exam6'];                                                                           
                $total6  = $test11 + $test12 + $exam6;
       
                 if($total6 >=70){
            $grade6 ="A" ;
            $remark6 = "Excellent";
           } elseif($total6 >= 60) {
            $grade6 = "B";
            $remark6 = "Very Good" ;
           } elseif($total6 >=50){
            $grade6 =  "C" ;
            $remark6 = "Good" ;
           } elseif ($total6 >=45){
            $grade6 = "D" ;
            $remark6 = "Fair" ;
           } elseif ($total6 >= 40){
            $grade6 = "E" ;
            $remark6 = "Pass" ;
            } elseif ($total1 >=35) {
            $grade6 = "F" ;
            $remark6= "Fail" ;
           } else {
            $grade6 = "Nil" ;
            $remark6 = "No result" ;
           }   
               
                $subject7 = $_POST['subject7'];
                $test13 =$_POST['test13'];                                                                           
                $test14 =$_POST['test14'];                                                                           
                $exam7 =$_POST['exam7'];                                                                           
                $total7  = $test13 + $test14 + $exam7;
       
                 if($total7 >=70){
            $grade7 ="A" ;
            $remark7 = "Excellent";
           } elseif($total7 >= 60) {
            $grade7 = "B";
            $remark7 = "Very Good" ;
           } elseif($total7 >=50){
            $grade7 =  "C" ;
            $remark7 = "Good" ;
           } elseif ($total7 >=45){
            $grade7 = "D" ;
            $remark7 = "Fair" ;
           } elseif ($total7 >= 40){
            $grade7 = "E" ;
            $remark7 = "Pass" ;
            } elseif ($total1 >=35) {
            $grade7 = "F" ;
            $remark7 = "Fail" ;
           } else {
            $grade7 = "Nil" ;
            $remark7 = "No result" ;
           }   
 

                $subject8 = $_POST['subject8'];
                $test15 =$_POST['test15'];                                                                           
                $test16 =$_POST['test16'];                                                                           
                $exam8 =$_POST['exam8'];                                                                           
                $total8  = $test15 + $test16 + $exam8;
       
                 if($total8 >=70){
            $grade8 ="A" ;
            $remark8 = "Excellent";
           } elseif($total8 >= 60) {
            $grade8 = "B";
            $remark8 = "Very Good" ;
           } elseif($total8 >=50){
            $grade8 =  "C" ;
            $remark8 = "Good" ;
           } elseif ($total8 >=45){
            $grade8 = "D" ;
            $remark8 = "Fair" ;
           } elseif ($total8 >= 40){
            $grade8 = "E" ;
            $remark8 = "Pass" ;
             } elseif ($total1 >=35) {
            $grade8 = "F" ;
            $remark8 = "Fail" ;
           } else {
            $grade8 = "Nil" ;
            $remark8 = "No result" ;
           }   
               

}
?>


        <input type="text" name="studentname" placeholder="Student Name" id="studentname" oninput="bam()" > <br><br>
        
        <select name="class" oninput="bam()"  id="class" >
            <option value="">--Class--</option>
            <option value="jss1">jss1</option>
            <option value="jss2">jss2</option>
            <option value="jss3">jss3</option>
            <option value="SS1">SS1</option>
            <option value="SS2">SS2</option>
            <option value="SS3">SS3</option>
        </select> <br> <br>

            <h1 id="sub"> SUBJECT</h1>

        <table id="table">
       <tr>
        <td><span> Test1 </span></td>
        <td> <span>Test 2</span> </td>
        <td> <span>Exam</span></td>
        <td> <span>Total</span></td>
       </tr>
       </table>
         <select  name="subject"  id="subject"   oninput="bam()" >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>


       <input type="number" name="test1"  id="t1" placeholder="Test 1" oninput="grade()">
       <input type="number" name="test2"  id="t2" placeholder="Test 2" oninput="grade()">
       <input type="number" name="exam"  id="e1" placeholder="Exam" oninput="grade()"> 
       <input type="number" name="total1" readonly id="tot1" placeholder="Total" oninput="grade()"> 
       <br> <br>



        <select  name="subject2"  id="subject2" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>


       <input type="number" name="test3"  id="t3" placeholder="Test 1" oninput="grade3()">
       <input type="number" name="test4"  id="t4" placeholder="Test 2" oninput="grade3()">
       <input type="number" name="exam1"  id="e2" placeholder="Exam"  oninput="grade3()"> 
       <input type="number" name="total2" readonly id="tot2" placeholder="Total"  oninput="grade3()"> <br><br>

        <select  name="subject3"  id="subject3" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test5"  id="t5" placeholder="Test 1" oninput="grade4()">
       <input type="number" name="test6"  id="t6" placeholder="Test 2" oninput="grade4()">
       <input type="number" name="exam3"  id="e3" placeholder="Exam" oninput="grade4()"> 
       <input type="number" name="total3" readonly id="tot3" placeholder="Total" oninput="grade4()"> <br><br>

       <select  name="subject4"  id="subject4" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test7"  id="t7" placeholder="Test 1" oninput="grade5()" >
       <input type="number" name="test8"  id="t8" placeholder="Test 2" oninput="grade5()" >
       <input type="number" name="exam4"  id="e4" placeholder="Exam"  oninput="grade5() "> 
       <input type="number" name="total4" readonly id="tot4" placeholder="Total"  oninput="grade5() "> <br> <br>

         <select  name="subject5"  id="subject5" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test9"  id="t9" placeholder="Test 1" oninput="grade6()">
       <input type="number" name="test10"  id="t10" placeholder="Test 2" oninput="grade6()">
       <input type="number" name="exam5"  id="e5" placeholder="Exam" oninput="grade6()"> 
       <input type="number" name="total5" readonly id="tot5" placeholder="Total" oninput="grade6()"> <br> <br>

       <select  name="subject6"  id="subject6" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test11"  id="t11" placeholder="Test 1" oninput="grade7()">
       <input type="number" name="test12"  id="t12" placeholder="Test 2" oninput="grade7()">
       <input type="number" name="exam6"  id="e6" placeholder="Exam" oninput="grade7()"> 
       <input type="number" name="total6" readonly id="tot6" placeholder="Total" oninput="grade7()"> <br><br>

  <select  name="subject7"  id="subject7" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test13"  id="t13" placeholder="Test 1" oninput="grade8()">
       <input type="number" name="test14"  id="t14" placeholder="Test 2" oninput="grade8()">
       <input type="number" name="exam7"  id="e7" placeholder="Exam" oninput="grade8()"> 
       <input type="number" name="total7" readonly id="tot7" placeholder="Total" oninput="grade8()"> <br><br>

  <select  name="subject8"  id="subject8" oninput="bam()"  >
            <option value="">Subject</option>

            <?php
            $statelist= "English, Mathematic, Basic Science, Computer, Civic Education, CRK, Physics, Biology, Introtech";
            $arrStates = explode (",", $statelist);
            $countstate=count($arrStates);
            $maincount=$countstate-1;
             for ($x= 0; $x <= $maincount; $x=$x+1) 
                 echo "<option value ='$arrStates[$x]'> $arrStates[$x] </option> ";

            ?> 
        </select> <br> <br>

       <input type="number" name="test15"  id="t15" placeholder="Test 1" oninput="grade9()">
       <input type="number" name="test16"  id="t16" placeholder="Test 2" oninput="grade9()">
       <input type="number"  name="exam8"  id="e8" placeholder="Exam" oninput="grade9()">
       <input type="number" name="total8" readonly id="tot8" placeholder="Total" oninput="grade9()">

        
        <label for="teacher" id="teach">Class Teacher's Remark</label> <br>
        <input type="text" name="teacherremarks" id="teacher" oninput="teacher()">
       
        
      <label for="principal" id="prin"> Principal Remark</label> <br>

        <input type="text" name="principalremarks" id="principal" oninput="teacher()">

       <button type="submit" name="submit" value="check result" id="submit" onclick="return confirm('Are you sure you want to submit this result')">Check result</button>


    </form>


    </div>
    
     <div id="third">
        <img src="image/download.png" id="logo2" alt="" logo="">
    <h1 id="ambrose2">Ambrose high school</h1> 
    <span id="v2">Result</span>

  
            
        </select> <br> <br>

            <!-- <h1 id="sub2"> SUBJECT</h1> -->


        <table id="table2">
       <tr>
       


        <th>SUBJECT</th>
        <th> TOTAL </th>
        <th> GRADE </th>
        <th>REMARK</th>
       </tr>

   
   <!-- echo "<tr>...</tr>"; -->
       
        <?php
        // $subject = $total1 = $grade1 = $remark1 = "";
        //  $subject2 = $total2 = $grade2 = $remark2 = "";
        //  $subject3 = $total3 = $grade3 = $remark3 = "";
        //  $subject4 = $total4 = $grade4 = $remark4 = "";
        //  $subject5 = $total5 = $grade5 = $remark5 = "";
        //  $subject6 = $total6 = $grade6 = $remark6 = "";
        //  $subject7 = $total7 = $grade7 = $remark7 = "";
        //  $subject8 = $total8 = $grade8 = $remark8 = "";

    if(isset($_POST['submit'])){ 

    
 echo "<p><strong>Student Name:</strong> " . htmlspecialchars($studentname) . "</p>";
echo "<p><strong>Class:</strong> " . htmlspecialchars($class) . "</p>";
   


      echo  "<tr>";
       echo " <td>" .htmlspecialchars($subject). "</td>";
       echo " <td>".htmlspecialchars ($total1). "</td>";
       echo " <td>".htmlspecialchars ($grade1). "</td>";
      echo " <td>" .htmlspecialchars($remark1). "</td>";
        echo "</tr>";

      
      echo  "<tr>";
       echo " <td>" .htmlspecialchars($subject2). "</td>";
       echo " <td>" .htmlspecialchars($total2). "</td>";
       echo " <td>" .htmlspecialchars($grade2). "</td>";
       echo " <td>" .htmlspecialchars($remark2). "</td>";
       echo "</tr>";


      echo  "<tr>";
       echo " <td>". htmlspecialchars($subject3). "</td>";
       echo " <td>" .htmlspecialchars($total3). "</td>";
       echo " <td>". htmlspecialchars($grade3). "</td>";
       echo " <td>".htmlspecialchars ($remark3). "</td>";
        echo "</tr>";

    

      echo  "<tr>";
       echo " <td>" .htmlspecialchars($subject4). "</td>";
       echo " <td>".htmlspecialchars($total4). "</td>";
       echo " <td>".htmlspecialchars ($grade4). "</td>";
       echo " <td>" .htmlspecialchars($remark4). "</td>";
        echo "</tr>";

    

      echo  "<tr>";
       echo " <td>".htmlspecialchars($subject5). "</td>";
       echo " <td>" .htmlspecialchars($total5). "</td>";
       echo " <td>". htmlspecialchars($grade5). "</td>";
       echo " <td>" .htmlspecialchars($remark5). "</td>";
       echo "</tr>";

      echo  "<tr>";
       echo " <td>".htmlspecialchars($subject6). "</td>";
       echo " <td>" .htmlspecialchars($total6). "</td>";
       echo " <td>". htmlspecialchars($grade6). "</td>";
       echo " <td>" .htmlspecialchars($remark6). "</td>";
       echo "</tr>";

      echo  "<tr>";
       echo " <td>".htmlspecialchars($subject7). "</td>";
       echo " <td>" .htmlspecialchars($total7). "</td>";
       echo " <td>". htmlspecialchars($grade7). "</td>";
       echo " <td>" .htmlspecialchars($remark7). "</td>";
       echo "</tr>";

      echo  "<tr>";
       echo " <td>".htmlspecialchars($subject8). "</td>";
       echo " <td>" .htmlspecialchars($total8). "</td>";
       echo " <td>". htmlspecialchars($grade8). "</td>";
       echo " <td>" .htmlspecialchars($remark8). "</td>";
       echo "</tr>";

       echo "<tr>";
       echo "<td> <strong>principal's remarks: </strong>".htmlspecialchars($principalremarks) ."</td>";

       echo "<td> <strong>teacher's remarks: </strong>".htmlspecialchars($teacherremarks) ."</td>";
       echo "</tr>";

    }

       ?>



       </table>

       
<!--       
        <label for="teacher" id="teach2">Class Teacher's Remark:</label> <br>
       <p id="teacher2">_____________________</p>


       <label for="principal" id="prin2"> Principal Remark </label>
       <p id="principal2">_________________</p>
        -->
<div class="bottomm">
    <p>&copy; 2026 Ambrose High School. All right reserved</p>
    <p>Designed by: <strong>BamCodeit</strong></p>
</div>



    </div>
    </div> 

    <script type="text/javascript">
        function greet() {
    const greetingElement = document.getElementById('greeting');
    const date = new Date();
    const hours = date.getHours();

    if (hours < 12) {
        greetingElement.innerText = 'Good Morning!';
    } else if (hours < 16) {
        greetingElement.innerText = 'Good Afternoon!';
    } else {
        greetingElement.innerText = 'Good Evening!';
    }
}
     

    
       

            function grade(){
           
            let t1=Number(document.getElementById("t1").value);
            let t2 =Number(document.getElementById("t2").value);
            let e1=Number(document.getElementById("e1").value);
            let tot1= t1+t2+e1;
            document.getElementById("tot1").value= tot1;

               }

            //Grading

  

                

         
       
            function grade3(){
           
            let t3=Number(document.getElementById("t3").value);
            let t4 =Number(document.getElementById("t4").value);
            let e2=Number(document.getElementById("e2").value);
            let tot2= t3+t4+e2;
            document.getElementById("tot2").innerHTML= tot2;
            document.getElementById("tot2").value= tot2;

    
            }

    

            function grade4(){
           
            let t5=Number(document.getElementById("t5").value);
            let t6 =Number(document.getElementById("t6").value);
            let e3=Number(document.getElementById("e3").value);
            let tot3= t5+t6+e3;
            document.getElementById("tot3").innerHTML= tot3;
            document.getElementById("tot3").value= tot3;

            //Grading and REMARK

    
            }

                
           function grade5(){
                
            let t7=Number(document.getElementById("t7").value);
            let t8 =Number(document.getElementById("t8").value);
            let e4=Number(document.getElementById("e4").value);
            let tot4= t7+t8+e4;
            document.getElementById("tot4").innerHTML= tot4;
            document.getElementById("tot4").value= tot4;

            //Grading and REMARK

            }


           function grade6(){
                
            let t9=Number(document.getElementById("t9").value);
            let t10 =Number(document.getElementById("t10").value);
            let e5=Number(document.getElementById("e5").value);

            let tot5= t9+t10+e5;
            document.getElementById("tot5").innerHTML= tot5;
            document.getElementById("tot5").value= tot5;

            //Grading and REMARK
          
            }

                
           function grade7(){
                
            let t11=Number(document.getElementById("t11").value);
            let t12=Number(document.getElementById("t12").value);
            let e6=Number(document.getElementById("e6").value);
            let tot6= t11+t12+e6;
            document.getElementById("tot6").innerHTML= tot6;
            document.getElementById("tot6").value= tot6;
}

            //Grading and REMARK
                
   

                
           function grade8(){
                
            let t13=Number(document.getElementById("t13").value);
            let t14=Number(document.getElementById("t14").value);
            let e7=Number(document.getElementById("e7").value);

            let tot7= t13+t14+e7;
            document.getElementById("tot7").innerHTML= tot7;
            document.getElementById("tot7").value= tot7;
}


            //Grading and REMARK
                
        
            
           function grade9(){
                
            let t15=Number(document.getElementById("t15").value);
            let t16=Number(document.getElementById("t16").value);
            let e8=Number(document.getElementById("e8").value);

            let tot8= t15+t16+e8;
            document.getElementById("tot8").innerHTML= tot8;
            document.getElementById("tot8").value= tot8;
}
           
            //Grading and REMARK
                

    </script>

   

<?php
// $subjects = [
//     "English",
//     "Mathematics",
//     "Basic Science",
//     "Computer",
//     "Civic Education",
//     "CRK",
//     "Physics",
//     "Biology",
//     "Intro Tech"
// ];

// function gradeResult($total) {
//     if ($total >= 70) return ["A", "Excellent"];
//     if ($total >= 60) return ["B", "Very Good"];
//     if ($total >= 50) return ["C", "Good"];
//     if ($total >= 45) return ["D", "Fair"];
//     if ($total >= 40) return ["E", "Pass"];
//     return ["F", "Fail"];
// }

// $results = [];

// if (isset($_POST['submit'])) {
//     for ($i = 1; $i <= 5; $i++) {
//         $subject = $_POST["subject$i"] ?? "";
//         $t1 = (int)($_POST["t{$i}1"] ?? 0);
//         $t2 = (int)($_POST["t{$i}2"] ?? 0);
//         $exam = (int)($_POST["e$i"] ?? 0);

//         $total = $t1 + $t2 + $exam;
//         [$grade, $remark] = gradeResult($total);

//         if ($subject) {
//             $results[] = compact('subject', 'total', 'grade', 'remark');
//         }
//     }
// }
?>




    
</body>
</html>