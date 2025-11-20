	<?php $contacts = $this->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'info_contacts', array('status' => 1), false, array(array('field' => 'sort_order', 'type' => 'ASC'))); ?>
	<div id="content_wrapper" class="wrapper_block content_wrapper">
		<div id="content" class="block content_block">
			<h1 class="title_big"><?= @$item_page['h1']; ?></h1>
			<div class="contacts_page">
				<div class="contacts_page_content">
					<?php if ($contacts) {
						$contacts_total = count($contacts); ?>
						<div class="contacts_page_content_inner">
							<div class="accordion_items_contacts accordion_items<?= (($contacts_total > 1) ? ' accordion_items_js' : '') ?>">
								<?php $n = 0;
								foreach ($contacts as $contact) {
									$n++; ?>
									<div class="accordion_item<?= (($contacts_total > 1) ? ' accordion_item_js' : '') ?>">
										<a href="#" class="accordion_item_title<?= (($contacts_total > 1) ? ' accordion_item_title_js' : '') ?><?= (($n == 1) ? ' active' : ''); ?>"><?= @$contact['name']; ?></a>
										<div class="accordion_item_content<?= (($contacts_total > 1) ? ' accordion_item_content_js' : '') ?>" <?= (($n == 1) ? ' style="display: block;"' : ''); ?>>
											<div class="content_text">
												<?php if (!empty($contact['info'])) { ?><p><strong><?= @$contact['info']; ?></strong></p><?php } ?>
												<?php $contact['phone'] = explode("\r\n", $contact['phone']); ?>
												<?php if (!empty($contact['phone'])) { ?>
													<?php foreach ($contact['phone'] as $phone) {
														$phone = trim($phone); ?>
														<?php if (!empty($phone)) { ?>
															<p><a href="tel:<?= @$phone; ?>"><span class="material-icons">phone</span> <?= @$phone; ?></a></p>
														<?php } ?>
													<?php } ?>
												<?php } ?>
												<?php $contact['email'] = explode("\r\n", $contact['email']); ?>
												<?php if (!empty($contact['email'])) { ?>
													<?php foreach ($contact['email'] as $email) {
														$email = trim($email); ?>
														<?php if (!empty($email)) { ?>
															<p><a href="mailto:<?= @$email; ?>"><span class="material-icons">email</span> <?= @$email; ?></a></p>
														<?php } ?>
													<?php } ?>
												<?php } ?>
												<?php $contact['site'] = explode("\r\n", $contact['site']); ?>
												<?php if (!empty($contact['site'])) { ?>
													<?php foreach ($contact['site'] as $site) {
														$site = trim($site); ?>
														<?php if (!empty($site)) { ?>
															<p><a href="<?= htmlspecialchars(@$site); ?>"><span class="material-icons">language</span> <?= @$site; ?></a></p>
														<?php } ?>
													<?php } ?>
												<?php } ?>
												<?= @$contact['content']; ?>
											</div>
										</div>
									</div>
								<?php } ?>
							</div>
						</div>
					<?php } ?>
				</div>

				<div class="contacts_page_form">
					<div class="contacts_page_form_inner">
						<form action="#" method="POST" class="ajax_form_js" id="contacts_form">
							<div class="input-field">
								<input type="text" name="name" id="contacts_name" class="autocomplete" required>
								<label for="contacts_name"><?= @$translations['contacts_form_name']; ?></label>
							</div>
							<div class="input-field">
								<input type="text" name="email" id="contacts_email" class="autocomplete" required>
								<label for="contacts_email"><?= @$translations['contacts_form_email']; ?></label>
							</div>
							<div class="input-field">
								<textarea name="message" id="contacts_message" class="materialize-textarea" style="height: 80px;"></textarea>
								<label for="contacts_message"><?= @$translations['contacts_form_message']; ?></label>
							</div>
							<div class="form_result text-center ajax_form_result_js"></div>
							<button class="btn btn-simple-filled btn-block"><?= @$translations['contacts_form_send']; ?></button>
						</form>
					</div>
				</div>
				<div class="clear"></div>
			</div>

			<div class="clear"></div>
		</div>
	</div>
	<?php ?>