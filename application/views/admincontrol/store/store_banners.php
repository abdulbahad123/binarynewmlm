<?php
$sf = [];
if (!empty($store_setting['storefront_sections'])) {
    $sf = is_array($store_setting['storefront_sections'])
        ? $store_setting['storefront_sections']
        : (json_decode($store_setting['storefront_sections'], true) ?: []);
}
$val = function($key, $default = '') use ($sf) {
    return isset($sf[$key]) && $sf[$key] !== '' ? $sf[$key] : $default;
};
?>
<div class="row">
	<div class="col-12">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				<?= htmlspecialchars($this->session->flashdata('success')) ?>
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		<?php endif; ?>
	</div>

	<div class="col-12">
		<form method="post" action="<?= base_url('admincontrol/store_banners_save') ?>" enctype="multipart/form-data">
			<!-- Top Announcement Ticker -->
			<div class="card shadow-sm border-0 mb-4">
				<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
					<h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Top Announcement Ticker Bar</h5>
					<a href="<?= base_url('store') ?>" target="_blank" class="btn btn-sm btn-light"><i class="fas fa-external-link-alt me-1"></i>Preview Store</a>
				</div>
				<div class="card-body row g-3">
					<div class="col-md-3">
						<label class="form-label fw-semibold">Show Ticker Bar</label>
						<select name="sf[ticker_enabled]" class="form-select">
							<option value="1" <?= $val('ticker_enabled', '1') === '1' ? 'selected' : '' ?>>Enabled</option>
							<option value="0" <?= $val('ticker_enabled', '1') === '0' ? 'selected' : '' ?>>Disabled</option>
						</select>
					</div>
					<div class="col-md-9">
						<label class="form-label fw-semibold">Ticker Items (comma-separated)</label>
						<input type="text" name="sf[ticker_items]" class="form-control"
							   value="<?= htmlspecialchars($val('ticker_items', '20% Offer, Best Sellers, New Arrivals, Free Delivery Over ₹999, Top Deals, Special Discounts')) ?>">
					</div>
				</div>
			</div>

			<!-- Hero Main Banner & 2 Side Promo Cards -->
			<div class="card shadow-sm border-0 mb-4">
				<div class="card-header bg-white">
					<h5 class="mb-0 fw-bold"><i class="fas fa-images me-2 text-primary"></i>Hero Main Banner &amp; Side Promo Cards</h5>
				</div>
				<div class="card-body row g-3">
					<div class="col-md-6">
						<div class="border rounded p-3 h-100">
						<div class="border rounded p-3">
							<h6 class="fw-bold text-primary mb-3">Main Hero Banner (Left)</h6>
							<div class="mb-2">
								<label class="form-label small fw-semibold">Promo Pill Badge</label>
								<input type="text" name="sf[hero_badge]" class="form-control" value="<?= htmlspecialchars($val('hero_badge', 'Get fresh curated products delivered to your doorstep')) ?>">
							</div>
							<div class="mb-2">
								<label class="form-label small fw-semibold">Hero Headline</label>
								<input type="text" name="sf[hero_title]" class="form-control" value="<?= htmlspecialchars($val('hero_title', 'Fresh Curated Deals 20% OFF Today')) ?>">
							</div>
							<div class="row g-2 mb-2">
								<div class="col-6">
									<label class="form-label small fw-semibold">Button Text</label>
									<input type="text" name="sf[hero_btn_text]" class="form-control" value="<?= htmlspecialchars($val('hero_btn_text', 'Shop Now')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Button Link</label>
									<input type="text" name="sf[hero_btn_link]" class="form-control" value="<?= htmlspecialchars($val('hero_btn_link', base_url('store/category'))) ?>">
								</div>
							</div>
							<div class="mb-2">
								<label class="form-label small fw-semibold">Hero Slide 1 Image Upload (or URL below)</label>
								<input type="file" name="hero_image_file" class="form-control form-control-sm mb-1" accept="image/*">
								<input type="text" name="sf[hero_image]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero_image', 'assets/images/site/nooryak-store-hero.jpg')) ?>">
							</div>
						</div>

						<div class="border rounded p-3 mt-3">
							<h6 class="fw-bold text-primary mb-2">Hero Slide 2 &amp; Slide 3 (Carousel)</h6>
							<div class="row g-2 mb-2">
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 2 Badge</label>
									<input type="text" name="sf[hero2_badge]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero2_badge', 'Limited Time Flash Deals')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 2 Headline</label>
									<input type="text" name="sf[hero2_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero2_title', 'Trending Lifestyle & Beauty Offers')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 2 Button Text</label>
									<input type="text" name="sf[hero2_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero2_btn_text', 'Explore Deals')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 2 Image Upload</label>
									<input type="file" name="hero2_image_file" class="form-control form-control-sm" accept="image/*">
									<input type="hidden" name="sf[hero2_image]" value="<?= htmlspecialchars($val('hero2_image', '')) ?>">
								</div>
							</div>
							<hr class="my-2">
							<div class="row g-2">
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 3 Badge</label>
									<input type="text" name="sf[hero3_badge]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero3_badge', 'Partner Exclusive Rewards')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 3 Headline</label>
									<input type="text" name="sf[hero3_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero3_title', 'New Arrivals With Fast INR Cashback')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 3 Button Text</label>
									<input type="text" name="sf[hero3_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('hero3_btn_text', 'Browse Store')) ?>">
								</div>
								<div class="col-6">
									<label class="form-label small fw-semibold">Slide 3 Image Upload</label>
									<input type="file" name="hero3_image_file" class="form-control form-control-sm" accept="image/*">
									<input type="hidden" name="sf[hero3_image]" value="<?= htmlspecialchars($val('hero3_image', '')) ?>">
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-6">
						<div class="border rounded p-3 mb-3">
							<h6 class="fw-bold text-warning mb-2">Side Promo Card 1 (Top Right)</h6>
							<div class="row g-2">
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Title</label>
									<input type="text" name="sf[promo1_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo1_title', 'GET 20% DISCOUNT')) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Button Text</label>
									<input type="text" name="sf[promo1_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo1_btn_text', 'Explore More')) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Link URL</label>
									<input type="text" name="sf[promo1_link]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo1_link', base_url('store/category'))) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Image Upload</label>
									<input type="file" name="promo1_image_file" class="form-control form-control-sm" accept="image/*">
									<input type="hidden" name="sf[promo1_image]" value="<?= htmlspecialchars($val('promo1_image', '')) ?>">
								</div>
							</div>
						</div>

						<div class="border rounded p-3">
							<h6 class="fw-bold text-success mb-2">Side Promo Card 2 (Bottom Right)</h6>
							<div class="row g-2">
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Title</label>
									<input type="text" name="sf[promo2_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo2_title', 'GET 10% DISCOUNT')) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Button Text</label>
									<input type="text" name="sf[promo2_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo2_btn_text', 'Explore More')) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Link URL</label>
									<input type="text" name="sf[promo2_link]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('promo2_link', base_url('store/category'))) ?>">
								</div>
								<div class="col-md-6">
									<label class="form-label small fw-semibold">Image Upload</label>
									<input type="file" name="promo2_image_file" class="form-control form-control-sm" accept="image/*">
									<input type="hidden" name="sf[promo2_image]" value="<?= htmlspecialchars($val('promo2_image', '')) ?>">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Split Promo & Newsletter Banner -->
			<div class="card shadow-sm border-0 mb-4">
				<div class="card-header bg-white">
					<h5 class="mb-0 fw-bold"><i class="fas fa-newspaper me-2 text-primary"></i>Split Promo &amp; Newsletter Banner</h5>
				</div>
				<div class="card-body row g-3">
					<div class="col-md-5 border-end">
						<h6 class="fw-bold mb-2">Split Promo (Left of Popular Items)</h6>
						<div class="mb-2">
							<label class="form-label small fw-semibold">Title</label>
							<input type="text" name="sf[split_promo_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('split_promo_title', 'Get 5% Discount')) ?>">
						</div>
						<div class="row g-2 mb-2">
							<div class="col-6">
								<label class="form-label small fw-semibold">Button Text</label>
								<input type="text" name="sf[split_promo_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('split_promo_btn_text', 'Shop')) ?>">
							</div>
							<div class="col-6">
								<label class="form-label small fw-semibold">Link URL</label>
								<input type="text" name="sf[split_promo_link]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('split_promo_link', base_url('store/category'))) ?>">
							</div>
						</div>
						<div>
							<label class="form-label small fw-semibold">Image Upload</label>
							<input type="file" name="split_promo_image_file" class="form-control form-control-sm" accept="image/*">
							<input type="hidden" name="sf[split_promo_image]" value="<?= htmlspecialchars($val('split_promo_image', '')) ?>">
						</div>
					</div>

					<div class="col-md-7">
						<h6 class="fw-bold mb-2">Newsletter Dark Banner</h6>
						<div class="row g-2">
							<div class="col-md-12">
								<label class="form-label small fw-semibold">Headline</label>
								<input type="text" name="sf[newsletter_title]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('newsletter_title', 'Subscribe to Our Newsletter and Enjoy Weekly 50% Discount Offer')) ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label small fw-semibold">Subtitle</label>
								<input type="text" name="sf[newsletter_subtitle]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('newsletter_subtitle', 'Start Your Daily Shopping with Nooryak')) ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label small fw-semibold">Button Text</label>
								<input type="text" name="sf[newsletter_btn_text]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('newsletter_btn_text', 'Continue Your Shopping')) ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label small fw-semibold">Banner Image Upload</label>
								<input type="file" name="newsletter_image_file" class="form-control form-control-sm" accept="image/*">
								<input type="hidden" name="sf[newsletter_image]" value="<?= htmlspecialchars($val('newsletter_image', '')) ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label small fw-semibold">Footer Business Hours</label>
								<input type="text" name="sf[footer_hours]" class="form-control form-control-sm" value="<?= htmlspecialchars($val('footer_hours', '10:00 - 18:00, Mon - Sat')) ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- 5 Trust Feature Badges -->
			<div class="card shadow-sm border-0 mb-4">
				<div class="card-header bg-white">
					<h5 class="mb-0 fw-bold"><i class="fas fa-shield-alt me-2 text-primary"></i>5 Trust Feature Badges</h5>
				</div>
				<div class="card-body row g-3">
					<?php
					$defaultFeatures = [
						1 => ['Free Delivery', 'From all orders over ₹1000'],
						2 => ['Easy Returns', '30 Days Return Policy'],
						3 => ['Secure Payment', '100% Safe Checkout'],
						4 => ['24/7 Support', 'Dedicated Assistance'],
						5 => ['Best Offers', 'Great Discounts Daily'],
					];
					foreach ($defaultFeatures as $fi => $df):
					?>
					<div class="col-md">
						<div class="border rounded p-2">
							<label class="form-label small fw-bold">Badge <?= $fi ?> Title</label>
							<input type="text" name="sf[feature<?= $fi ?>_title]" class="form-control form-control-sm mb-2" value="<?= htmlspecialchars($val("feature{$fi}_title", $df[0])) ?>">
							<label class="form-label small fw-semibold">Subtitle</label>
							<input type="text" name="sf[feature<?= $fi ?>_sub]" class="form-control form-control-sm" value="<?= htmlspecialchars($val("feature{$fi}_sub", $df[1])) ?>">
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="text-end mb-4">
				<button type="submit" class="btn btn-primary btn-lg px-5">
					<i class="fas fa-save me-2"></i>Save Storefront Banners &amp; Sections
				</button>
			</div>
		</form>
	</div>
</div>

