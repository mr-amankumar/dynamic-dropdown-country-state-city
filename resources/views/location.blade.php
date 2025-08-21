<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dynamic Dropdown</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        .form-label {
            font-weight: bold;
        }
        .form-control-custom {
            width: 100%;
            height: 34px;
            padding: 6px 12px;
            font-size: 14px;
            line-height: 1.42857143;
            color: #555;
            background-color: #fff;
            background-image: none;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
            transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
    <div class="col-xs-12 text-center">
        <h1 class="text-success my-4">Dynamic Dropdown: Country, State, City</h1>
    </div>
</div>
        <hr>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12 form-group">
                <label for="country" class="form-label">Select Country</label>
                <select name="country" id="country" class="form-control-custom">
                 <option value="">Choose Country</option>
                    @foreach($countries as $country)
                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 col-sm-6 col-xs-12 form-group">
                <label for="state" class="form-label">Select State</label>
                <select name="state" id="state" class="form-control-custom">
                    <option value="">Select State</option>
                </select>
            </div>

            <div class="col-md-4 col-sm-6 col-xs-12 form-group">
                <label for="city" class="form-label">Select City</label>
                <select name="city" id="city" class="form-control-custom">
                    <option value="">Select City</option>
                </select>
            </div>
        </div>
    </div>

    <script>
      $(document).ready(function(){
        $("#country").on('change',function(){
         var countryId = this.value;
          if(countryId){
            $.ajax({
             url: "/get-state/" + countryId,
             type: "GET",
             success: function(res){
                $("#state").html('<option value="">Choose Your State</option>');
                $.each(res, function(key, value){
                 $("#state").append('<option value = " '+ value.id+' "> ' + value.name + '</option>');
                }); 
             }
            });
          }

        });

    //   for city
      $("#state").on('change',function(){
           var stateId =     this.value;
           if(stateId){
            $.ajax({
                url: "/get-city/" + stateId,
                type: "GET",
                success: function(res){
                    $("#city").html('<option value="">New City</option>');
                    $.each(res, function(key,value){
                     $("#city").append('<option value = " '+ value.id +' ">'+ value.name +'</option>');
                    });
                }
            });
           }
      });

      });
    </script>
   
</body>
</html>