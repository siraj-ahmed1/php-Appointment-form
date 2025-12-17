<?php
include('Form_Crude.php');

if(isset($_POST['submit'])){
	$first_name=$_POST['first_name'];
	$last_name=$_POST['last_name'];
	$phone_no=$_POST['phone_no'];
	$email=$_POST['email'];
	$appointment_date=$_POST['appointment_date'];
	$appointment_time=$_POST['appointment_time'];
	$stylist_preference=$_POST['stylist_preference'];
	$services=$_POST['services'];
	$preferred_appointment=$_POST['preferred_appointment'];
	$chemical_treatment=$_POST['chemical_treatment'];
	$allergy_sensitivities=$_POST['allergy_sensitivities'];
	$language=$_POST['language'];
	$special_requirement=$_POST['special_requirement'];
	
	$insert ="INSERT INTO `form_detail`(`first_name`, `last_name`, `phone_no`, `email`, `appointment_date`, `appointment_time`, `stylist_preference`, `services`, `preferred_appointment`, `chemical_treatment`, `allergy_sensitivities`, `language`, `special_requirement`) VALUES ('$first_name','$last_name','$phone_no','$email','$appointment_date','$appointment_time','$stylist_preference','$services','$preferred_appointment','$chemical_treatment','$allergy_sensitivities','$language','$special_requirement')";
	
	$qry=mysqli_query($connect,$insert);
	if($qry==true){
		echo "<script>alert('Done! data added successfully');</script>";
	}
}

?>
<html>
<head>
<title>Form.php</title>

<style>
body{
    font-family: Arial, Helvetica, sans-serif;
    background:#f2f2f2;
}

.container{
    width:1000px;
    margin:30px auto;
    background:#fff;
    border-radius:6px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

/* HEADER */
.header{
    background:#d86a7c;
    color:#fff;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:6px 6px 0 0;
}
.header h1{
    margin:0;
    font-size:24px;
}
.header small{
    font-size:13px;
}

/* SECTION TITLE */
.section-title{
    background:#a33c5e;
    color:#fff;
    padding:6px 16px;
    display:inline-block;
    margin:25px 0 10px 25px;
    border-radius:20px;
    font-size:14px;
}

/* FORM */
.form-area{
    padding:0 25px 25px;
}

.row{
    display:flex;
    gap:20px;
    margin-bottom:12px;
}

.col{
    flex:1;
}

label{
    font-size:13px;
    display:block;
    margin-bottom:5px;
}

input[type=text],
input[type=email],
input[type=date],
input[type=time],
textarea{
    width:100%;
    padding:8px;
    border:1px solid #999;
    border-radius:6px;
}

textarea{
    height:90px;
    resize:none;
}

/* CHECK & RADIO */
.check-group,
.radio-group{
    margin:6px 0;
    font-size:13px;
}

/* TWO COLUMN LOWER AREA */
.bottom-area{
    display:flex;
    gap:30px;
}

/* LANGUAGE */
.language{
    margin-top:20px;
    font-size:13px;
}
.language ul{
    list-style:none;
    padding:0;
}
.language li{
    margin:4px 0;
}

/* SUBMIT */
.submit-btn{
    margin:20px 25px;
}
.submit-btn input{
    padding:10px 30px;
    background:#a33c5e;
    color:#fff;
    border:none;
    border-radius:20px;
    cursor:pointer;
}
</style>
</head>

<body>

<form method="POST" action="Full_Form.php">

<div class="container">

    <div class="header">
        <div>
            <h1>Hair Salon Appointment</h1>
            <small>Client Details & Hair Salon Appointment Form</small>
        </div>
        <strong>INFINITY</strong>
    </div>

    <!-- PERSONAL INFO -->
    <span class="section-title">Personal Information</span>

    <div class="form-area">
        <div class="row">
            <div class="col">
                <label>First Name:</label>
                <input type="text" name="first_name">
            </div>
            <div class="col">
                <label>Last Name:</label>
                <input type="text" name="last_name">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Phone Number:</label>
                <input type="text" name="phone_no">
            </div>
            <div class="col">
                <label>Email Address:</label>
                <input type="email" name="email">
            </div>
        </div>
    </div>

    <!-- APPOINTMENT -->
    <span class="section-title">Appointment Details</span>

    <div class="form-area">

        <div class="row">
            <div class="col">
                <label>Appointment Date:</label>
                <input type="date" name="appointment_date">
            </div>
            <div class="col">
                <label>Appointment Time:</label>
                <input type="time" name="appointment_time">
            </div>
        </div>

        <label>Stylist Preference Choice:</label>
        <input type="text" name="stylist_preference">

        <div class="bottom-area">

            <!-- LEFT -->
            <div class="col">
                <label>Services Requested (Check all that apply):</label>
                <div class="check-group"><input type="checkbox" name="services" value="Haircut"> Haircut</div>
                <div class="check-group"><input type="checkbox" name="services" value="Coloring"> Coloring</div>
                <div class="check-group"><input type="checkbox" name="services" value="Styling"> Styling</div>
                <div class="check-group"><input type="checkbox" name="services" value="Extensions"> Extensions</div>
                <div class="check-group"><input type="checkbox" name="services" value="Other"> Other</div>

                <label style="margin-top:10px;">Preferred Communication:</label>
                <div class="radio-group"><input type="radio" name="preferred_appointment" value="Text"> Text Message</div>
                <div class="radio-group"><input type="radio" name="preferred_appointment" value="Email"> Email</div>
                <div class="radio-group"><input type="radio" name="preferred_appointment" value="Call"> Phone Call</div>
            </div>

            <!-- RIGHT -->
            <div class="col">
                <label>Have you had any chemical treatments recently?</label>
                <div class="radio-group"><input type="radio" name="chemical_treatment" value="Yes"> Yes</div>
                <div class="radio-group"><input type="radio" name="chemical_treatment" value="No"> No</div>

                <label>Any allergies or sensitivities?</label>
                <div class="radio-group"><input type="radio" name="allergy_sensitivities" value="Yes"> Yes</div>
                <div class="radio-group"><input type="radio" name="allergy_sensitivities" value="No"> No</div>

                <label>If yes, please specify:</label>
                <textarea name="special_requirement"></textarea>
            </div>

            <!-- LANGUAGE -->
            <div class="language">
                <label>Select Language</label>
                <ul>
                    <li><input type="radio" name="language" value="English"> English</li>
                    <li><input type="radio" name="language" value="Urdu"> Urdu</li>
                    <li><input type="radio" name="language" value="Punjabi"> Punjabi</li>
                    <li><input type="radio" name="language" value="Other"> Other</li>
                </ul>
            </div>

        </div>
    </div>

    <div class="submit-btn">
        <input type="submit" name="submit" value="Submit">
    </div>

</div>
</form>

</body>
</html>
