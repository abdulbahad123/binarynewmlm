<div class="alert alert-success py-2 mb-3">
	<small>Your order total will be deducted directly from your <strong>Repurchase / Shopping Wallet</strong>.</small>
</div>
<div class="payment-button-group">
	<button type="button" class="btn btn-default" onclick='backCheckout()'>Back</button>
	<button id="button-confirm" class="btn btn-primary">Confirm &amp; Pay with Repurchase Wallet</button>
</div>
<script type="text/javascript">
	$("#button-confirm").click(function(){
		$this = $(this);
		$this.prop('disabled', true);

		$.ajax({
			url:'<?= $gatewayData['payment_confirmation'] ?>',
			type:'POST',
			dataType:'json',
			data:$('[name^="comment"]').serialize(),
			beforeSend:function(){$("#button-confirm").btn("loading");},
			complete:function(){$("#button-confirm").btn("reset");},
			success:function(json){
				$container = $("#checkout-confirm");
				$container.find(".has-error").removeClass("has-error");
				$container.find("span.text-danger").remove();

				if(json['errors']){
					$this.prop('disabled', false);
					if(json['errors']['comment']){
						$.each(json['errors']['comment'], function(ii,jj){
						    var $ele = $container.find('#comment_textarea'+ ii);
						    if($ele.length){
						        $ele.parents(".form-group").addClass("has-error");
						        $ele.after("<span class='text-danger'>"+ jj +"</span>");
						    }
						});
					}
				}

				if(json['success']){
					$.ajax({
						url:'<?= $gatewayData['confirm_payment'] ?>',
						type:'POST',
						dataType:'json',
						data:{
							payment_gateway: $('input[name="payment_gateway"]:checked').val()
						},
						beforeSend:function(){
							$this.btn("loading");
						},
						complete:function(){
							$this.btn("reset");
						},
						success:function(json){
							if(json['redirect']){
								window.location = json['redirect'];
							}
							if(json['warning']){
								$this.prop('disabled', false);
								alert(json['warning']);
							}
						},
					});
				}
			},
		});
	});
</script>
