<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }
    .sex{
        background-color: red;
        color: black;
        boder: 2px solid black;
        justify-content: center;
        padding: 20px;
    }
    .h1{
        text-align: center;
        font-size: 50px;
    }
    </style>
<body>
    <div class="sex">
        <h1 class="h1">hiiiiiii</h1>
<?php 
echo"<h3>checking eligibility for sex</h3>";
$age = 3;
if($age>18){
    echo"eligible for hiii";
    }else if($age==18){
        echo"just eligible";

    }else{
        echo"not eligible";
    }

    //array
    $a=0;
    echo"<br>";
    $language=array("php","java");
        while($a<count($language)){
        echo"the value of a is $language[$a]";
        echo"<br>";
        $a++;
    }


    //loop
    //function 
function Print1(){
    echo"this is sex function ";
}
Print1();

//string
$str="this is a string";
echo"<br>";
$len=strlen($str);
echo"the length of string is $len";
?>

    </div>
</body>
</html>