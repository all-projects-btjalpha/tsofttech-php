
  $(document).on("submit", "#CarFroms", function () {
      $.ajax({
        type: "POST",
        url: "ajax/car_fleet.php",
        processData: false,
        contentType: false,
        data: new FormData(this),
        beforeSend: function () {
          $("#car_save").attr("disabled", "disabled");
          $("#car_save").text("Please Wait..");
          $("#loader").show();
        },
        complete: function () {
          $("#car_save").removeAttr("disabled", "disabled");
          $("#car_save").text("Save");
        },
        success: function (data) {
          data = JSON.parse(data);
          if (data.status) {
            swicon = "success";
            msg = data.message;
            srbSweetAlret(msg, swicon);
            window.setTimeout(function () {
                location.reload();
            }, 300);
          } else {
            swicon = "warning";
            msg = data.message;
            srbSweetAlret(msg, swicon);
          }
        },
      });
    
  });

  $(document).on("click", ".blgDltBtn", function () {
    var blogid = $(this).attr("data-id");
    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          data: {
            blogid: blogid,
            type: "blg_dlt",
          },
          type: "post",
          url: "ajax/blog.php",
          success: function (data) {
            data = JSON.parse(data);
            if (data.status) {
              swicon = "success";
              msg = data.message;
              srbSweetAlret(msg, swicon);
              window.setTimeout(function () {
                location.reload();
              }, 300);
            } else {
              swicon = "warning";
              msg = data.message;
              srbSweetAlret(msg, swicon);
            }
          },
        });
      }
    });
  });
  $(document).on("change", "#blogSts", function () {
    id = $(this).attr("data-id");
    sts = $(this).val();
  
    $.ajax({
      data: {
        id: id,
        sts: sts,
        type: "blg_sts",
      },
      type: "post",
      url: "ajax/blog.php",
      success: function (data) {
        data = JSON.parse(data);
        if (data.status) {
          swicon = "success";
          msg = data.message;
          srbSweetAlret(msg, swicon);
          window.setTimeout(function () {
            location.reload();
          }, 1000);
        } else {
          swicon = "warning";
          msg = data.message;
          srbSweetAlret(msg, swicon);
        }
      },
    });
  });
  $(document).on("submit", "#EditblogForms", function () {
    $.ajax({
      type: "POST",
      url: "ajax/blog.php",
      processData: false,
      contentType: false,
      data: new FormData(this),
      beforeSend: function () {
        $("#EditBlog").attr("disabled", "disabled");
        $("#EditBlog").text("Please Wait..");
        $("#loader").show();
      },
      complete: function () {
        $("#EditBlog").removeAttr("disabled", "disabled");
        $("#EditBlog").text("Submit");
      },
      success: function (data) {
        data = JSON.parse(data);
        if (data.status) {
          swicon = "success";
          msg = data.message;
          srbSweetAlret(msg, swicon);
          window.setTimeout(function () {
            location.reload();
          }, 300);
        } else {
          swicon = "warning";
          msg = data.message;
          srbSweetAlret(msg, swicon);
        }
      },
    });
  });
 /*----------*/
 // Submit form for adding a new car category
$(document).on("submit", "#CarCategoryForm", function (event) {
    event.preventDefault(); // Prevent the default form submission

    $.ajax({
        type: "POST",
        url: "ajax/car_category.php",
        processData: false,
        contentType: false,
        data: new FormData(this),
       beforeSend: function () {
    $("#category_save").attr("disabled", "disabled");
    $("#category_save").text("Please Wait...");
    $("#loader").show(); // Show loader if you have one
},
complete: function () {
    $("#category_save").removeAttr("disabled");
    $("#category_save").text("Save");
    $("#loader").hide(); // Hide loader after completion
},

        success: function (data) {
            data = JSON.parse(data);
            let swicon, msg; // Declare variables for the icon and message
            if (data.status) {
                swicon = "success";
                msg = data.message;
                srbSweetAlret(msg, swicon);
                setTimeout(function () {
                    location.reload(); // Reload the page after 300ms
                }, 300);
            } else {
                swicon = "warning";
                msg = data.message;
                srbSweetAlret(msg, swicon);
            }
        },
        error: function (xhr, status, error) {
            // Handle any errors from the AJAX request
            console.error("AJAX Error: ", status, error);
            let swicon = "error";
            let msg = "An error occurred while processing your request. Please try again.";
            srbSweetAlret(msg, swicon);
        },
    });
});



$(document).on("click", ".blgDltBtn", function () {
    var blogid = $(this).attr("data-id");
    Swal.fire({
      title: "Are you sure?",
      text: "You won't be able to revert this!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Yes, delete it!",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          data: {
            blogid: blogid,
            type: "blg_dlt",
          },
          type: "post",
          url: "ajax/blog.php",
          success: function (data) {
            data = JSON.parse(data);
            if (data.status) {
              swicon = "success";
              msg = data.message;
              srbSweetAlret(msg, swicon);
              window.setTimeout(function () {
                location.reload();
              }, 300);
            } else {
              swicon = "warning";
              msg = data.message;
              srbSweetAlret(msg, swicon);
            }
          },
        });
      }
    });
  });
  $(document).on("change", "#blogSts", function () {
    id = $(this).attr("data-id");
    sts = $(this).val();
  
    $.ajax({
      data: {
        id: id,
        sts: sts,
        type: "blg_sts",
      },
      type: "post",
      url: "ajax/blog.php",
      success: function (data) {
        data = JSON.parse(data);
        if (data.status) {
          swicon = "success";
          msg = data.message;
          srbSweetAlret(msg, swicon);
          window.setTimeout(function () {
            location.reload();
          }, 1000);
        } else {
          swicon = "warning";
          msg = data.message;
          srbSweetAlret(msg, swicon);
        }
      },
    });
  });
  $(document).on("submit", "#EditblogForms", function () {
    $.ajax({
      type: "POST",
      url: "ajax/blog.php",
      processData: false,
      contentType: false,
      data: new FormData(this),
      beforeSend: function () {
        $("#EditBlog").attr("disabled", "disabled");
        $("#EditBlog").text("Please Wait..");
        $("#loader").show();
      },
      complete: function () {
        $("#EditBlog").removeAttr("disabled", "disabled");
        $("#EditBlog").text("Submit");
      },
      success: function (data) {
        data = JSON.parse(data);
        if (data.status) {
          swicon = "success";
          msg = data.message;
          srbSweetAlret(msg, swicon);
          window.setTimeout(function () {
            location.reload();
          }, 300);
        } else {
          swicon = "warning";
          msg = data.message;
          srbSweetAlret(msg, swicon);
        }
      },
    });
  }); 
