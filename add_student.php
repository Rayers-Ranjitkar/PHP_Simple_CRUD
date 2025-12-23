<?php
include 'header.php';

//-------------------------------Custom Functions.................................................
function formatName($name) {
    return trim($name); 
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false; //!== false as when filter_var finds correct email, it returns string and not true
}

function cleanSkills($string) {
    return explode(",", $string);
}

function saveStudent($name, $email, $skillsArray) {
    $studentData = [ //php array
        'name' => $name,
        'email' => $email,
        'skills' => $skillsArray
    ];

    try{
        if(file_put_contents("student.txt",json_encode($studentData)) == false){ //first file put contents run and tries to store if, true it stores else this handling runs
            throw new Exception("Failed to write to file.");
        }
    }catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
//..........................................

//Handling the form ........................................................................................
if (isset($_POST['submit'])) {  // running only after form submit aka when our POST super global has 'submit' keyname as if don't check this then, this line runs for every page laod causing issue
    $Name = $_POST['name'];
    $Email = $_POST['email'];
    $Skills=  $_POST['skills'];

    // $SkillsArr = explode(",",$Skills); //Converting normal comma separated Text to array
    // print_r($SkillsArr); //Now this PHP array = Js object like

    //Form Validation
    //Checking if input fields are empty
    if (empty($Name)) {
        die ("<script>alert('Name cannot be empty!');</script>"); //die as i want the program to not execute anymore
    } elseif (empty($Email)) {
        die ("<script>alert('Password cannot be empty!');</script>");
    } elseif (empty($Skills)) {
        die ("<script>alert('Skills cannot be empty!');</script>");
    }

    //Formatting name
    $Name = formatName($Name);

    // Validating email
    if (!validateEmail($Email)){
        die("<script>alert('Invalid email address!');</script>");
    }

    // Cleaning skills
    $skillsArray = cleanSkills($Skills);

    // Saving student data in student.txt
    saveStudent($Name, $Email, $skillsArray);

    echo "<script>alert('Student info saved successfully!');</script>";
}
//............................................................................................................



//Validating the email
//  $isValidEmail = false;

// if(filter_var($email,FILTER_VALIDATE_EMAIL) ){ //what runs first so first filter_var() runs and returns true or false. //FILTER_VALIDATE_EMAIL handles most standard email formats and is the easiest way. filter_var() is a built-in PHP function that filters a variable according to a specified filter. Its basic syntax is: filter_var($variable, $filter);.....................$filter → the type of validation or filter you want to apply (e.g., FILTER_VALIDATE_EMAIL)
//     $isValidEmail = true;
// }else{
//     die ("<script>alert('Invalid email address! exact one (@ and .) is required. ');</script>");
// }

//Converting php array to JSON and storing it in a our file
// try{
//     if(file_put_contents("studentss.txt",json_encode($SkillsArr)) == false){ //first file put contents run and tries to store if, true it stores else this handling runs
//         throw new Exception("Failed to write to file.");
//     }
// }catch (Exception $e) {
//     echo "Error: " . $e->getMessage();
// }

?>

<h2>Add Student Info</h2>

<form action="" method="post"> <!-- if we want the form to be handled in the same file, we keep it emptyh -->
    <label>Name:</label><br>
    <input type="text" name="name" ><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" ><br><br>

    <label>Skills (comma-separated):</label><br>
    <input type="text" name="skills" placeholder="PHP, HTML, CSS" ><br><br>

    <input type="submit" name="submit" value="Add Student">
</form>



<?php
include 'footer.php';
?>
