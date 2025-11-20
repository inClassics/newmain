<html>

<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8">
</head>

<body cellspacing="0" cellpadding="0" bgcolor="" style="margin:0px;">
	<table cellspacing="0" cellpadding="0" border="0" align="center" width="100%" style="table-layout:fixed">
		<tbody>
			<tr>
				<td align="center">
					<table border="0" cellspacing="0" cellpadding="0" style="font-family:Helvetica,Arial,sans-serif;min-width:290px;margin-bottom:30px;" width="640">
						<tbody>
							<tr>
								<td>
									<table border="0" cellspacing="0" cellpadding="0" width="100%" style="width:100%;">
										<tbody>
											<tr>
												<td style="text-align:center; width:100%;">
													<a href="<?= 'http://' . $_SERVER['HTTP_HOST']; ?>" target="_blank">
														<img src="<?= 'http://' . $_SERVER['HTTP_HOST']; ?>/custom/images/logo.jpg" style="max-width:200px;">
													</a>
													<br>
													<br>
												</td>
											</tr>
											<tr style="background:<?= @$GLOBALS['email_head_bg']; ?>;">
												<td style="color:<?= @$GLOBALS['email_head_color']; ?>; font-weight:bold; text-align:center; width:100%; background:<?= @$GLOBALS['email_head_bg']; ?>;">
													<br>
													<div style="font-size:20px; text-transform:uppercase;">
														<a href="<?= 'http://' . $_SERVER['HTTP_HOST']; ?>" target="_blank" style="text-decoration:none; color:#ffffff;"><?= @$GLOBALS['site_name']; ?></a>
													</div>
													<br>
												</td>
											</tr>

											<tr style="background:#ffffff">
												<td>
													<div style="min-height:200px; font-size:14px;">
														<h4 style="font-size:15px; padding-bottom:10px;"><?= @$email_content['title'] ?></h4>
														<?= @$email_content['text'] ?>
													</div>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
	</table>
</body>

</html>