// login form
$('#form_login').on('submit',function(e){
	$.ajax({
		url:FRONT_SITE_PATH+'login_register_submit',
		type:'post',
		data:$('#form_login').serialize(),
		success:function(result){
			var data=$.parseJSON(result);
			if(data.status=='error'){
				$('#login_msg').html(data.msg);
			}

			var is_Checkout = $("#is_checkout").val();

			if(is_Checkout == 'yes'){
				window.location.href=FRONT_SITE_PATH+"checkout";
			}else if(data.status=='success'){
				window.location.href=FRONT_SITE_PATH+"index";
			}
		}
		
	});
	e.preventDefault();
});

// register form

$('#frmRegister').on('submit',function(e){
	$('.error_field').html('');
	$("#register_submit").attr("disabled",true);
	$("#register_submit").html("Please wait..");
	$.ajax({
		url:FRONT_SITE_PATH+'login_register_submit',
		type:'post',
		data:$('#frmRegister').serialize(),
		success:function(result){
			$("#register_submit").attr("disabled",false);
	        $("#register_submit").html("Register");
			var data=$.parseJSON(result);
			if(data.status=='error'){
				$('#'+data.field).html(data.msg);
			}
			if(data.status=='success'){
				$('#'+data.field).html(data.msg);
				$('#frmRegister')[0].reset();
			}
		}
		
	});
	e.preventDefault();
});	

// forget password 


$('#form-forget').on('submit',function(e){
	$("#forget_submit").attr("disabled",true);
	$("#forget_submit").html("Please wait..");
	$.ajax({
		url:FRONT_SITE_PATH+'login_register_submit',
		type:'post',
		data:$('#form-forget').serialize(),
		success:function(result){
			$("#forget_submit").attr("disabled",false);
			$("#forget_submit").html("Send");
			var data=$.parseJSON(result);
			if(data.status=='error'){
				$('#login_msg').html(data.msg);
			}
			if(data.status=='success'){
				window.location.href=FRONT_SITE_PATH+"message";
			}
		}
		
	});
	e.preventDefault();
});


//Profile
$('#form_profile').on('submit',function(e){
	$("#submit_profile").attr("disabled",true);
	$("#submit_profile").html("Please wait..");

	$.ajax({
		url:FRONT_SITE_PATH+'profile_submit',
		type:'post',
		data:$('#form_profile').serialize(),
		success:function(result){
			var data=$.parseJSON(result);
			if(data.status == 'success'){
				$("#sess_name").html($("#unme").val());
				swal({
					title: "Profile",
					text: data.msg,
					icon: "success",
					button: "ok",
				  });
				$("#submit_profile").attr("disabled",false);
				$("#submit_profile").html("Save");
			}
		}
	});
	e.preventDefault();
});


// password
$('#form_pass').on('submit',function(e){
	$("#pass_submit").attr("disabled",true);
	$("#pass_submit").html("Please wait..");

	$.ajax({
		url:FRONT_SITE_PATH+'profile_submit',
		type:'post',
		data:$('#form_pass').serialize(),
		success:function(result){
			var data=$.parseJSON(result);
			if(data.status == 'success'){
				swal({
					title: "Success",
					text: data.msg,
					icon: "success",
					button: "ok",
				  });

				$('#form_pass')[0].reset();
				$("#pass_submit").attr("disabled",false);
				$("#pass_submit").html("Update");
			}

			if(data.status == 'error'){
				swal({
					title: "Error",
					text: data.msg,
					icon: "error",
					button: "ok",
				  });

				$("#pass_submit").attr("disabled",false);
				$("#pass_submit").html("Update");
			}
		}
	});
	e.preventDefault();
});	


// add to cart

function addto_cart(id,type){
	var qty = $("#qty_"+id).val();
	var attr = $('input[name="size_'+id+'"]:checked').val();

		$.ajax({
			url:FRONT_SITE_PATH+"manage_cart",
			type:"post",
			data:"attr="+attr+"&qty="+qty+"&type="+type,
			success:function(result){
				var data = $.parseJSON(result);
		        $("#totalCartproduct").html(data.totalCartproduct);
		        $("#totalprice").html(data.totalprice+'PKR');
			}
		})	
}


function delete_cart(id,is_type){	
	$.ajax({
		url:FRONT_SITE_PATH+"manage_cart",
		type:"post",
		data:"attr="+id+"&type=delete",
		success:function(result){
			if(is_type=='load'){
				window.location.href = window.location.href;
			}else{
				var data = $.parseJSON(result);
				$("#totalCartdish").html(data.totalCartdish);
				$("#shop_added_msg_"+id).html("");
				if(data.totalCartdish == 0){
					$(".shopping-cart-content").remove();
					$("#totalprice").html("");
				}else{
					var tp1 = data.totalprice;
					$("#shopTotal").html(tp1+'$');
					$("#attr_"+id).remove();
					$("#totalprice").html(data.totalprice+'PKR');
				}
			}		
		}
	})
}