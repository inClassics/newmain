						<?php include('blocks/alerts_view.php'); ?>
						
						<div class="content_library_title">Library</div>
						<div class="content_library_subtitle"><a href="#">Clear FILTER</a></div>
						<form action="#" method="POST" class="ajax_items_form_js" id="compositions_filter_form">
							<input type="hidden" name="base_url" value="/library">
							<div class="compositions_filter_letters compositions_filter_letters_js text-center">
								<input type="radio" id="filter_letter_1" name="filter[letter]" value="A">
								<label for="filter_letter_1"> A </label>
								<input type="radio" id="filter_letter_2" name="filter[letter]" value="B">
								<label for="filter_letter_2"> B </label>
								<input type="radio" id="filter_letter_3" name="filter[letter]" value="C">
								<label for="filter_letter_3"> C </label>
								<input type="radio" id="filter_letter_4" name="filter[letter]" value="D">
								<label for="filter_letter_4"> D </label>
								<input type="radio" id="filter_letter_5" name="filter[letter]" value="F">
								<label for="filter_letter_5"> F </label>
								<input type="radio" id="filter_letter_6" name="filter[letter]" value="G">
								<label for="filter_letter_6"> G </label>
								<input type="radio" id="filter_letter_7" name="filter[letter]" value="H">
								<label for="filter_letter_7"> H </label>
								<input type="radio" id="filter_letter_8" name="filter[letter]" value="I">
								<label for="filter_letter_8"> I </label>
								<input type="radio" id="filter_letter_9" name="filter[letter]" value="K">
								<label for="filter_letter_9"> K </label>
								<input type="radio" id="filter_letter_10" name="filter[letter]" value="L">
								<label for="filter_letter_10"> L </label>
								<input type="radio" id="filter_letter_11" name="filter[letter]" value="M">
								<label for="filter_letter_11"> M </label>
								<input type="radio" id="filter_letter_12" name="filter[letter]" value="O">
								<label for="filter_letter_12"> O </label>
								<input type="radio" id="filter_letter_13" name="filter[letter]" value="P">
								<label for="filter_letter_13"> P </label>
								<input type="radio" id="filter_letter_14" name="filter[letter]" value="R">
								<label for="filter_letter_14"> R </label>
								<input type="radio" id="filter_letter_15" name="filter[letter]" value="S">
								<label for="filter_letter_15"> S </label>
								<input type="radio" id="filter_letter_16" name="filter[letter]" value="T">
								<label for="filter_letter_16"> T </label>
								<input type="radio" id="filter_letter_17" name="filter[letter]" value="U">
								<label for="filter_letter_17"> U </label>
								<input type="radio" id="filter_letter_18" name="filter[letter]" value="V">
								<label for="filter_letter_18"> V </label>
								<input type="radio" id="filter_letter_19" name="filter[letter]" value="W">
								<label for="filter_letter_19"> W </label>
								<input type="radio" id="filter_letter_20" name="filter[letter]" value="Y">
								<label for="filter_letter_20"> Y </label>
								<input type="radio" id="filter_letter_21" name="filter[letter]" value="Ž">
								<label for="filter_letter_21"> Ž </label>
							</div>
							<div class="library_form_filters">
								<div class="library_form_filter">
									<div class="library_form_filter_inner">
										<div class="input-field">
											<input type="text" name="filter[search]" id="autocomplete-search" class="autocomplete">
											<label for="autocomplete-search">Search</label>
										</div>
									</div>
								</div>
								<div class="library_form_filter">
									<div class="library_form_filter_inner">
										<div class="input-field">
											<select class="select_2_simple select_2_js" name="filter[categories_id]" id="filter_categories">
												<option value="0" data-select2-id="select2-data-2-njab">All</option>
												<option value="1">Violin</option>
												<option value="5">Violin I</option>
												<option value="9">Violin II</option>
												<option value="10">Cello</option>
												<option value="8">Bass</option>
												<option value="7">Score</option>
												<option value="14">Percussion</option>
												<option value="11">Flute</option>
												<option value="12">Viole</option>
												<option value="13">Clarinet</option>
												<option value="15">Piano</option>
											</select>
											<label for="filter_categories">Category</label>
										</div>
									</div>
								</div>
								<div class="library_form_filter">
									<div class="library_form_filter_inner">
										<div class="input-field">
											<select class="select_2_simple select_2_js" name="filter[instruments_id]" id="filter_instruments">
												<option value="0" data-select2-id="select2-data-2-njab">All</option>
												<option value="1">Violin</option>
												<option value="5">Violin I</option>
												<option value="9">Violin II</option>
												<option value="10">Cello</option>
												<option value="8">Bass</option>
												<option value="7">Score</option>
												<option value="14">Percussion</option>
												<option value="11">Flute</option>
												<option value="12">Viole</option>
												<option value="13">Clarinet</option>
												<option value="15">Piano</option>
											</select>
											<label for="filter_instruments">Instrument</label>
										</div>
									</div>
								</div>
							</div>
						</form>
						<div class="compositions_items ajax_items_html_js" data-area="compositions">
							<div class="compositions_item compositions_item_js">
								<div class="compositions_item_name_wrapper">
									<div class="compositions_item_download">
										<a href="#">
											<span class="material-icons compositions_item_download_folder">folder</span>
											<span class="material-icons-outlined compositions_item_download_icon">file_download</span>
										</a>
									</div>
									<div class="compositions_item_name_block compositions_item_title_js">
										<div class="compositions_item_name">Schumann R. <div class="compositions_item_file_label">Score</div></div>
										<div class="compositions_item_subname">6 Fugen BACH</div>
									</div>
									<div class="compositions_item_buttons">
										<a href="#" class="compositions_item_button" onclick="copytext('//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf');">
											<i class="material-icons-outlined">copy</i>
										</a>
										<a href="#" class="compositions_item_button dropdown-trigger dropdown_js" data-target="file_1">
											<i class="material-icons">more_vert</i>
										</a>
										<ul class="dropdown-content" id="file_1">
											<li><a href="#"><i class="material-icons-outlined">share</i> Share</a></li>
											<li><a href="#"><i class="material-icons-outlined">edit</i> Edit</a></li>
											<li><a href="#"><i class="material-icons-outlined">disabled_visible</i> Revoke access</a></li>
											<li><a href="#"><i class="material-icons-outlined">delete</i> To trash</a></li>
										</ul>
									</div>
								</div>
								<div class="compositions_item_content compositions_item_content_js" style="display: none;">
									<div class="compositions_item_files">
										<div class="compositions_item_file">
											<div class="compositions_item_file_cell">
												<div class="compositions_item_file_label">Score</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_big">
												<div class="compositions_item_file_name_block">
													<a href="//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf" target="_blank" download="filename" class="compositions_item_file_download">
														<span class="compositions_item_file_name">Schumann_6_Fugen_BACH.pdf</span>
													</a>
												</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_buttons">
												<div class="compositions_item_buttons">
													<a href="#" class="compositions_item_button" onclick="copytext('//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf');">
														<i class="material-icons-outlined">copy</i>
													</a>
													<a href="#" class="compositions_item_button dropdown-trigger dropdown_js" data-target="file_1_1">
														<i class="material-icons">more_vert</i>
													</a>
													<ul class="dropdown-content" id="file_1_1">
														<li><a href="#"><i class="material-icons-outlined">share</i> Share</a></li>
														<li><a href="#"><i class="material-icons-outlined">edit</i> Edit</a></li>
														<li><a href="#"><i class="material-icons-outlined">disabled_visible</i> Revoke access</a></li>
														<li><a href="#"><i class="material-icons-outlined">delete</i> To trash</a></li>
													</ul>
												</div>
											</div>
										</div>
										<div class="compositions_item_file">
											<div class="compositions_item_file_cell">
												<div class="compositions_item_file_label">Score</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_big">
												<div class="compositions_item_file_name_block">
													<a href="//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf" target="_blank" download="filename" class="compositions_item_file_download">
														<span class="compositions_item_file_name">Schumann_6_Fugen_BACH.pdf</span>
													</a>
												</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_buttons">
												<div class="compositions_item_buttons">
													<a href="#" class="compositions_item_button" onclick="copytext('//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf');">
														<i class="material-icons-outlined">copy</i>
													</a>
													<a href="#" class="compositions_item_button dropdown-trigger dropdown_js" data-target="file_1_1">
														<i class="material-icons">more_vert</i>
													</a>
													<ul class="dropdown-content" id="file_1_1">
														<li><a href="#"><i class="material-icons-outlined">share</i> Share</a></li>
														<li><a href="#"><i class="material-icons-outlined">edit</i> Edit</a></li>
														<li><a href="#"><i class="material-icons-outlined">disabled_visible</i> Revoke access</a></li>
														<li><a href="#"><i class="material-icons-outlined">delete</i> To trash</a></li>
													</ul>
												</div>
											</div>
										</div>
										<div class="compositions_item_file">
											<div class="compositions_item_file_cell">
												<div class="compositions_item_file_label">Score</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_big">
												<div class="compositions_item_file_name_block">
													<a href="//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf" target="_blank" download="filename" class="compositions_item_file_download">
														<span class="compositions_item_file_name">Schumann_6_Fugen_BACH.pdf</span>
													</a>
												</div>
											</div>
											<div class="compositions_item_file_cell compositions_item_file_cell_buttons">
												<div class="compositions_item_buttons">
													<a href="#" class="compositions_item_button" onclick="copytext('//files.gidonkremer.net/compositions/240/Schumann_6_Fugen_BACH.pdf');">
														<i class="material-icons-outlined">copy</i>
													</a>
													<a href="#" class="compositions_item_button dropdown-trigger dropdown_js" data-target="file_1_1">
														<i class="material-icons">more_vert</i>
													</a>
													<ul class="dropdown-content" id="file_1_1">
														<li><a href="#"><i class="material-icons-outlined">share</i> Share</a></li>
														<li><a href="#"><i class="material-icons-outlined">edit</i> Edit</a></li>
														<li><a href="#"><i class="material-icons-outlined">disabled_visible</i> Revoke access</a></li>
														<li><a href="#"><i class="material-icons-outlined">delete</i> To trash</a></li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
						</div>
						<div class="pagination ajax_items_pagination_js" data-area="compositions" data-form="compositions_filter_form">
							<ul>
								<li>
									<strong>1</strong>
								</li>
								<li>
									<a href="/library?page=2" data-ci-pagination-page="2">2</a>
								</li>
								<li>
									<a href="/library?page=3" data-ci-pagination-page="3">3</a>
								</li>
								<li>
									<a href="/library?page=2" data-ci-pagination-page="2" rel="next">&gt;</a>
								</li>
								<li>
									<a href="/library?page=11" data-ci-pagination-page="11">Last ›</a>
								</li>
							</ul>
						</div>