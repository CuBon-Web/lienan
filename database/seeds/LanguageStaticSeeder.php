<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LanguageStaticSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $catalog = $this->catalog();

        foreach ($this->cmsStrings() as $vi => $en) {
            if (!isset($catalog[$vi])) {
                $catalog[$vi] = ['vi' => $vi, 'en-US' => $en];
            }
        }

        foreach ($this->extraCatalog() as $key => $values) {
            $catalog[$key] = $values;
        }

        $normalized = [];
        foreach ($catalog as $key => $values) {
            $storeKey = (string) $key;
            if (mb_strlen($storeKey) > 255) {
                $storeKey = 'cms_' . substr(md5($storeKey), 0, 16);
            }
            $normalized[$storeKey] = $values;
        }
        $catalog = $normalized;

        foreach ($catalog as $key => $values) {
            $vi = $values['vi'] ?? $key;
            $en = $values['en-US'] ?? $vi;

            $exists = DB::table('language_static')->where('languageKey', $key)->first();
            if ($exists) {
                DB::table('language_static')->where('languageKey', $key)->update([
                    'languageDefaultValue' => $vi,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('language_static')->insert([
                    'languageKey' => $key,
                    'languageDefaultValue' => $vi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            foreach (['vi' => $vi, 'en-US' => $en] as $code => $value) {
                $row = DB::table('language_static_by_lang')
                    ->where('languageStaticKey', $key)
                    ->where('languageCode', $code)
                    ->first();
                if ($row) {
                    DB::table('language_static_by_lang')
                        ->where('languageStaticKey', $key)
                        ->where('languageCode', $code)
                        ->update(['languageValue' => $value]);
                } else {
                    DB::table('language_static_by_lang')->insert([
                        'languageStaticKey' => $key,
                        'languageCode' => $code,
                        'languageValue' => $value,
                    ]);
                }
            }
        }

        $this->updateEnglishPages();
        $this->updateMultilingualJson();

        if (function_exists('forgetLanguageCache')) {
            forgetLanguageCache();
        }
    }

    private function catalog()
    {
        return [
            'menu_home' => ['vi' => 'Trang chủ', 'en-US' => 'Home'],
            'menu_about' => ['vi' => 'Giới thiệu', 'en-US' => 'About us'],
            'menu_products' => ['vi' => 'Sản phẩm', 'en-US' => 'Products'],
            'menu_projects' => ['vi' => 'Dự án', 'en-US' => 'Projects'],
            'menu_news' => ['vi' => 'Tin tức', 'en-US' => 'News'],
            'menu_contact' => ['vi' => 'Liên hệ', 'en-US' => 'Contact'],
            'contact' => ['vi' => 'Liên hệ', 'en-US' => 'Contact'],
            'contact_us' => ['vi' => 'Liên hệ với chúng tôi', 'en-US' => 'Contact us'],
            'contact_now' => ['vi' => 'Liên hệ ngay', 'en-US' => 'Contact now'],
            'open_menu' => ['vi' => 'Mở menu', 'en-US' => 'Open menu'],
            'search' => ['vi' => 'Tìm kiếm', 'en-US' => 'Search'],
            'search_placeholder' => ['vi' => 'Bạn cần tìm gì...', 'en-US' => 'What are you looking for...'],
            'back_to_top' => ['vi' => 'Lên đầu trang', 'en-US' => 'Back to top'],
            'address' => ['vi' => 'Địa chỉ', 'en-US' => 'Address'],
            'address_colon' => ['vi' => 'Địa chỉ:', 'en-US' => 'Address:'],
            'phone' => ['vi' => 'Điện thoại', 'en-US' => 'Phone'],
            'phone_colon' => ['vi' => 'Điện thoại:', 'en-US' => 'Phone:'],
            'phone_number' => ['vi' => 'Số điện thoại', 'en-US' => 'Phone number'],
            'phone_number_colon' => ['vi' => 'Số điện thoại:', 'en-US' => 'Phone number:'],
            'email' => ['vi' => 'Email', 'en-US' => 'Email'],
            'email_colon' => ['vi' => 'Email:', 'en-US' => 'Email:'],
            'policy' => ['vi' => 'Chính sách', 'en-US' => 'Policies'],
            'support' => ['vi' => 'Hỗ trợ', 'en-US' => 'Support'],
            'location' => ['vi' => 'Vị trí', 'en-US' => 'Location'],
            'faq' => ['vi' => 'Câu hỏi thường gặp', 'en-US' => 'FAQ'],
            'request_quote' => ['vi' => 'Nhận báo giá', 'en-US' => 'Get a quote'],
            'copyright' => ['vi' => 'Bản quyền thuộc về', 'en-US' => 'Copyright'],
            'provided_by' => ['vi' => 'Cung cấp bởi', 'en-US' => 'Provided by'],
            'close' => ['vi' => 'Đóng', 'en-US' => 'Close'],
            'zalo_account' => ['vi' => 'Tài khoản Zalo:', 'en-US' => 'Zalo account:'],
            'send_request' => ['vi' => 'Gửi yêu cầu', 'en-US' => 'Send request'],
            'contact_form_intro' => ['vi' => 'Nếu bạn có thắc mắc gì, có thể gửi yêu cầu cho chúng tôi, và chúng tôi sẽ liên lạc lại với bạn sớm nhất có thể.', 'en-US' => 'If you have any questions, send us a request and we will get back to you as soon as possible.'],
            'full_name' => ['vi' => 'Họ và tên', 'en-US' => 'Full name'],
            'full_name_colon' => ['vi' => 'Họ và tên:', 'en-US' => 'Full name:'],
            'full_name_placeholder' => ['vi' => 'Họ và tên...', 'en-US' => 'Full name...'],
            'phone_placeholder' => ['vi' => 'Số điện thoại...', 'en-US' => 'Phone number...'],
            'choose_date' => ['vi' => 'Chọn ngày', 'en-US' => 'Choose date'],
            'choose_date_colon' => ['vi' => 'Chọn ngày:', 'en-US' => 'Choose date:'],
            'note' => ['vi' => 'Ghi chú', 'en-US' => 'Note'],
            'note_colon' => ['vi' => 'Ghi chú:', 'en-US' => 'Note:'],
            'about_us' => ['vi' => 'Về chúng tôi', 'en-US' => 'About us'],
            'about_us_title' => ['vi' => 'Về Chúng Tôi', 'en-US' => 'About Us'],
            'company_name' => ['vi' => 'Công ty Cổ phần Thiết bị và Phụ tùng Liên An', 'en-US' => 'Lien An Equipment and Parts Joint Stock Company'],
            'featured_products' => ['vi' => 'Sản phẩm nổi bật', 'en-US' => 'Featured products'],
            'featured_products_desc' => ['vi' => 'Máy khoan, máy nén khí, phụ tùng và lốp chuyên dụng. Giá theo báo giá.', 'en-US' => 'Drilling rigs, air compressors, spare parts and specialty tires. Price on request.'],
            'view_all' => ['vi' => 'Xem tất cả', 'en-US' => 'View all'],
            'view_all_products' => ['vi' => 'Xem tất cả sản phẩm', 'en-US' => 'View all products'],
            'featured_categories' => ['vi' => 'Danh mục sản phẩm nổi bật', 'en-US' => 'Featured product categories'],
            'featured_categories_desc' => ['vi' => 'Phụ tùng và thiết bị đang phân phối', 'en-US' => 'Spare parts and equipment we distribute'],
            'view_category' => ['vi' => 'Xem danh mục', 'en-US' => 'View category'],
            'explore_category' => ['vi' => 'Khám phá sản phẩm trong danh mục', 'en-US' => 'Explore products in'],
            'why_choose' => ['vi' => 'Vì sao chọn LIEN AN?', 'en-US' => 'Why choose LIEN AN?'],
            'why_choose_desc' => ['vi' => 'Uy tín, chất lượng, hiệu quả — hàng đúng xuất xứ, dịch vụ sau bán hàng', 'en-US' => 'Reputation, quality, efficiency — genuine origin and after-sales service'],
            'projects_done' => ['vi' => 'Công trình đã triển khai', 'en-US' => 'Completed projects'],
            'our_projects' => ['vi' => 'Dự án của chúng tôi', 'en-US' => 'Our projects'],
            'view_project' => ['vi' => 'Xem dự án', 'en-US' => 'View project'],
            'work_process' => ['vi' => 'Quy trình làm việc', 'en-US' => 'Working process'],
            'work_process_desc' => ['vi' => 'Từ tiếp nhận yêu cầu đến bàn giao và hỗ trợ', 'en-US' => 'From request intake to handover and support'],
            'cta_title' => ['vi' => 'Gửi yêu cầu thiết bị, phụ tùng hoặc báo giá', 'en-US' => 'Send an equipment, spare-part or quotation request'],
            'cta_desc' => ['vi' => 'Gửi model máy, mã phụ tùng hoặc nhu cầu lốp chuyên dụng. LIEN AN JSC tư vấn và báo giá.', 'en-US' => 'Send the machine model, part code or specialty tire need. LIEN AN JSC will advise and quote.'],
            'team' => ['vi' => 'Đội ngũ', 'en-US' => 'Team'],
            'team_desc' => ['vi' => 'Kinh doanh và kỹ thuật', 'en-US' => 'Sales and technical'],
            'view_team' => ['vi' => 'Xem đội ngũ LIEN AN', 'en-US' => 'View the LIEN AN team'],
            'reviews' => ['vi' => 'Đánh giá từ khách hàng', 'en-US' => 'Customer reviews'],
            'reviews_desc' => ['vi' => 'Sự tin tưởng của khách hàng là sự nỗ lực không ngừng của chúng tôi', 'en-US' => 'Customer trust is the result of our continuous effort'],
            'faq_desc' => ['vi' => 'Báo giá, hàng sẵn kho, bảo trì và bảo hành', 'en-US' => 'Quotations, stock availability, maintenance and warranty'],
            'faq_page_desc' => ['vi' => 'Giải đáp thắc mắc thường gặp về sản phẩm và dịch vụ.', 'en-US' => 'Answers to common questions about our products and services.'],
            'faq_empty' => ['vi' => 'Chưa có câu hỏi thường gặp.', 'en-US' => 'No FAQs yet.'],
            'latest_news' => ['vi' => 'Tin tức mới nhất', 'en-US' => 'Latest news'],
            'latest_news_desc' => ['vi' => 'Tin tức và hoạt động mới nhất tại LIEN AN JSC', 'en-US' => 'Latest news and activities at LIEN AN JSC'],
            'read_more' => ['vi' => 'Đọc tiếp', 'en-US' => 'Read more'],
            'partners' => ['vi' => 'Đối tác hãng', 'en-US' => 'Brand partners'],
            'brand' => ['vi' => 'Thương hiệu', 'en-US' => 'Brand'],
            'contact_price' => ['vi' => 'Liên hệ', 'en-US' => 'Contact'],
            'add_wishlist' => ['vi' => 'Thêm vào yêu thích', 'en-US' => 'Add to wishlist'],
            'view_detail' => ['vi' => 'Xem chi tiết', 'en-US' => 'View details'],
            'quick_view' => ['vi' => 'Xem nhanh', 'en-US' => 'Quick view'],
            'add_to_cart' => ['vi' => 'Thêm vào giỏ hàng', 'en-US' => 'Add to cart'],
            'add_to_cart_short' => ['vi' => 'Thêm vào giỏ', 'en-US' => 'Add to cart'],
            'in_stock' => ['vi' => 'Còn hàng', 'en-US' => 'In stock'],
            'category' => ['vi' => 'Danh mục', 'en-US' => 'Category'],
            'category_colon' => ['vi' => 'Danh mục:', 'en-US' => 'Category:'],
            'status' => ['vi' => 'Tình trạng', 'en-US' => 'Status'],
            'status_colon' => ['vi' => 'Tình trạng:', 'en-US' => 'Status:'],
            'quantity' => ['vi' => 'Số lượng', 'en-US' => 'Quantity'],
            'quantity_colon' => ['vi' => 'Số lượng:', 'en-US' => 'Quantity:'],
            'call_now' => ['vi' => 'Gọi ngay', 'en-US' => 'Call now'],
            'call_hotline' => ['vi' => 'Gọi hotline', 'en-US' => 'Call hotline'],
            'compare_product' => ['vi' => 'So sánh sản phẩm', 'en-US' => 'Compare products'],
            'product_description' => ['vi' => 'Mô tả sản phẩm', 'en-US' => 'Product description'],
            'specifications' => ['vi' => 'Thông số kỹ thuật', 'en-US' => 'Specifications'],
            'related_products' => ['vi' => 'Sản phẩm liên quan', 'en-US' => 'Related products'],
            'no_specs' => ['vi' => 'Chưa có thông số kỹ thuật.', 'en-US' => 'No specifications yet.'],
            'all_products' => ['vi' => 'Tất cả sản phẩm', 'en-US' => 'All products'],
            'search_product_placeholder' => ['vi' => 'Nhập tên sản phẩm...', 'en-US' => 'Enter product name...'],
            'price_range' => ['vi' => 'Khoảng giá', 'en-US' => 'Price range'],
            'price_from' => ['vi' => 'Giá từ', 'en-US' => 'Price from'],
            'price_to' => ['vi' => 'Giá đến', 'en-US' => 'Price to'],
            'apply_price' => ['vi' => 'Áp dụng giá', 'en-US' => 'Apply price'],
            'filter_by_tag' => ['vi' => 'Lọc theo tag', 'en-US' => 'Filter by tag'],
            'showing' => ['vi' => 'Đang hiển thị:', 'en-US' => 'Showing:'],
            'clear_filter' => ['vi' => 'Xóa lọc', 'en-US' => 'Clear filters'],
            'no_tag_data' => ['vi' => 'Chưa có dữ liệu tag để lọc.', 'en-US' => 'No tags available to filter.'],
            'close_filter' => ['vi' => 'Đóng bộ lọc', 'en-US' => 'Close filters'],
            'showing_products' => ['vi' => 'sản phẩm', 'en-US' => 'products'],
            'filter' => ['vi' => 'Bộ lọc', 'en-US' => 'Filters'],
            'sort_products' => ['vi' => 'Sắp xếp sản phẩm', 'en-US' => 'Sort products'],
            'newest' => ['vi' => 'Mới nhất', 'en-US' => 'Newest'],
            'oldest' => ['vi' => 'Cũ nhất', 'en-US' => 'Oldest'],
            'price_asc' => ['vi' => 'Giá thấp đến cao', 'en-US' => 'Price: low to high'],
            'price_desc' => ['vi' => 'Giá cao đến thấp', 'en-US' => 'Price: high to low'],
            'search_results' => ['vi' => 'Kết quả tìm kiếm', 'en-US' => 'Search results'],
            'search_again' => ['vi' => 'Tìm lại sản phẩm...', 'en-US' => 'Search products again...'],
            'no_products_found' => ['vi' => 'Không tìm thấy sản phẩm', 'en-US' => 'No products found'],
            'try_other_keyword' => ['vi' => 'Thử từ khóa khác hoặc xem toàn bộ danh mục sản phẩm.', 'en-US' => 'Try another keyword or browse the full product catalog.'],
            'news_categories' => ['vi' => 'Danh mục tin tức', 'en-US' => 'News categories'],
            'all_news' => ['vi' => 'Tất cả tin tức', 'en-US' => 'All news'],
            'latest_posts' => ['vi' => 'Bài viết mới', 'en-US' => 'Latest posts'],
            'no_posts' => ['vi' => 'Chưa có bài viết nào trong mục này.', 'en-US' => 'No posts in this section yet.'],
            'share' => ['vi' => 'Chia sẻ', 'en-US' => 'Share'],
            'related_posts' => ['vi' => 'Bài viết liên quan', 'en-US' => 'Related posts'],
            'news_list_desc' => ['vi' => 'Cập nhật tin tức, kiến thức và hoạt động mới nhất', 'en-US' => 'Latest news, knowledge and activities'],
            'project_categories' => ['vi' => 'Danh mục dự án', 'en-US' => 'Project categories'],
            'all_projects' => ['vi' => 'Tất cả dự án', 'en-US' => 'All projects'],
            'no_projects' => ['vi' => 'Chưa có dự án nào trong mục này.', 'en-US' => 'No projects in this section yet.'],
            'featured_projects' => ['vi' => 'Dự án nổi bật', 'en-US' => 'Featured projects'],
            'no_featured_projects' => ['vi' => 'Chưa có dự án nổi bật.', 'en-US' => 'No featured projects yet.'],
            'no_image' => ['vi' => 'Chưa có ảnh', 'en-US' => 'No image'],
            'project_info' => ['vi' => 'Thông tin dự án', 'en-US' => 'Project information'],
            'project_images' => ['vi' => 'Hình ảnh dự án', 'en-US' => 'Project images'],
            'project_location' => ['vi' => 'Địa điểm', 'en-US' => 'Location'],
            'project_time' => ['vi' => 'Thời gian thực hiện', 'en-US' => 'Timeline'],
            'project_scale' => ['vi' => 'Quy mô', 'en-US' => 'Scale'],
            'contact_consult' => ['vi' => 'Liên hệ tư vấn', 'en-US' => 'Contact for advice'],
            'prev_project' => ['vi' => 'Dự án trước', 'en-US' => 'Previous project'],
            'next_project' => ['vi' => 'Dự án tiếp', 'en-US' => 'Next project'],
            'go_back' => ['vi' => 'Quay lại', 'en-US' => 'Back'],
            'other_projects' => ['vi' => 'Dự án khác', 'en-US' => 'Other projects'],
            'zoom' => ['vi' => 'Phóng to', 'en-US' => 'Zoom'],
            'office' => ['vi' => 'Văn phòng đại diện', 'en-US' => 'Representative office'],
            'hotline_sub' => ['vi' => 'Hotline phụ', 'en-US' => 'Secondary hotline'],
            'contact_page_desc' => ['vi' => 'Gửi yêu cầu tư vấn, chúng tôi sẽ phản hồi sớm nhất có thể.', 'en-US' => 'Send a consultation request and we will respond as soon as possible.'],
            'send_info' => ['vi' => 'Gửi thông tin', 'en-US' => 'Send information'],
            'content' => ['vi' => 'Nội dung', 'en-US' => 'Message'],
            'phone_required' => ['vi' => 'Điện thoại*', 'en-US' => 'Phone*'],
            'quote_form_title' => ['vi' => 'Nhập thông tin để nhận báo giá', 'en-US' => 'Enter your details to get a quote'],
            'quote_form_desc' => ['vi' => 'Bạn hãy điền nội dung tin nhắn vào form dưới đây và gửi cho chúng tôi. Chúng tôi sẽ trả lời bạn sau khi nhận được.', 'en-US' => 'Fill in the form below and send it to us. We will reply after we receive your request.'],
            'send_message' => ['vi' => 'Gửi tin nhắn', 'en-US' => 'Send message'],
            'cart' => ['vi' => 'Giỏ hàng', 'en-US' => 'Cart'],
            'your_cart' => ['vi' => 'Giỏ hàng của bạn', 'en-US' => 'Your cart'],
            'order_summary' => ['vi' => 'Tóm tắt đơn hàng', 'en-US' => 'Order summary'],
            'total' => ['vi' => 'Tổng tiền', 'en-US' => 'Total'],
            'place_order' => ['vi' => 'Đặt hàng', 'en-US' => 'Place order'],
            'continue_shopping' => ['vi' => 'Tiếp tục mua sắm', 'en-US' => 'Continue shopping'],
            'clear_cart' => ['vi' => 'Xóa tất cả', 'en-US' => 'Clear all'],
            'empty_cart' => ['vi' => 'Giỏ hàng trống', 'en-US' => 'Your cart is empty'],
            'empty_cart_desc' => ['vi' => 'Bạn chưa có sản phẩm nào trong giỏ hàng.', 'en-US' => 'You have no products in your cart yet.'],
            'explore_products' => ['vi' => 'Khám phá sản phẩm', 'en-US' => 'Explore products'],
            'checkout' => ['vi' => 'Thanh toán', 'en-US' => 'Checkout'],
            'checkout_order' => ['vi' => 'Thanh toán đơn hàng', 'en-US' => 'Checkout'],
            'shipping_info' => ['vi' => 'Thông tin nhận hàng', 'en-US' => 'Shipping information'],
            'your_order' => ['vi' => 'Đơn hàng của bạn', 'en-US' => 'Your order'],
            'payment_method' => ['vi' => 'Phương thức thanh toán', 'en-US' => 'Payment method'],
            'cod' => ['vi' => 'Thanh toán khi nhận hàng (COD)', 'en-US' => 'Cash on delivery (COD)'],
            'cod_desc' => ['vi' => 'Thanh toán tiền mặt khi nhận được hàng.', 'en-US' => 'Pay in cash when you receive the goods.'],
            'payos' => ['vi' => 'Thanh toán online (PayOS)', 'en-US' => 'Online payment (PayOS)'],
            'payos_desc' => ['vi' => 'Chuyển hướng sang cổng thanh toán an toàn.', 'en-US' => 'You will be redirected to a secure payment gateway.'],
            'back_to_cart' => ['vi' => 'Quay lại giỏ hàng', 'en-US' => 'Back to cart'],
            'order_success' => ['vi' => 'Đặt hàng thành công', 'en-US' => 'Order placed successfully'],
            'sku' => ['vi' => 'Mã sản phẩm:', 'en-US' => 'SKU:'],
            'options' => ['vi' => 'Tùy chọn', 'en-US' => 'Options'],
            'new_product' => ['vi' => 'Hàng mới', 'en-US' => 'New'],
            'best_seller' => ['vi' => 'Bán chạy', 'en-US' => 'Best seller'],
            'quick_contact' => ['vi' => 'Liên hệ nhanh', 'en-US' => 'Quick contact'],
            'contact_channels' => ['vi' => 'Kênh liên hệ', 'en-US' => 'Contact channels'],
            'outstanding_numbers' => ['vi' => 'Con số nổi bật', 'en-US' => 'Key figures'],
            'cart_add_failed' => ['vi' => 'Không thêm được giỏ hàng', 'en-US' => 'Could not add to cart'],
            'quickview_failed' => ['vi' => 'Không tải được xem nhanh', 'en-US' => 'Could not load quick view'],
            'cart_added' => ['vi' => 'Đã thêm vào giỏ hàng', 'en-US' => 'Added to cart'],
            'updating' => ['vi' => 'Đang cập nhật', 'en-US' => 'Updating'],
            'comments_zero' => ['vi' => '0 bình luận', 'en-US' => '0 comments'],
            'contentgoodservice' => ['vi' => 'LIEN AN JSC đồng hành sau bán hàng, hỗ trợ kỹ thuật và cung cấp phụ tùng đúng mã cho máy khoan, máy nén khí và thiết bị mỏ.', 'en-US' => 'LIEN AN JSC supports after-sales service, technical assistance and genuine spare parts for drilling rigs, air compressors and mining equipment.'],
            'contentIndependent' => ['vi' => 'Đội ngũ kỹ thuật LIEN AN JSC tư vấn model máy, mã phụ tùng và giải pháp khí nén phù hợp từng công trình.', 'en-US' => 'The LIEN AN JSC technical team advises on machine models, part codes and compressed-air solutions for each project.'],
            'ContentLightingManufacturer' => ['vi' => 'LIEN AN JSC cung cấp máy khoan thủy lực, máy nén khí, phụ tùng và lốp chuyên dụng cho ngành khai thác mỏ và công nghiệp.', 'en-US' => 'LIEN AN JSC supplies hydraulic drilling rigs, air compressors, spare parts and specialty tires for mining and industry.'],
            'goodservice' => ['vi' => 'Dịch Vụ Tốt', 'en-US' => 'Good service'],
            'Independent' => ['vi' => 'Tư vấn kỹ thuật', 'en-US' => 'Technical consulting'],
            'LightingManufacturer' => ['vi' => 'Thiết bị và phụ tùng Liên An', 'en-US' => 'Lien An equipment and parts'],
            'whychoisee' => ['vi' => 'Vì sao nên chọn LIEN AN JSC', 'en-US' => 'Why choose LIEN AN JSC'],
        ];
    }

    private function extraCatalog()
    {
        return [
            'about_intro_1' => ['vi' => 'LIEN AN JSC được thành lập từ năm 2010. Là nhà cung cấp chuyên nghiệp hàng đầu về máy khoan thủy lực, máy nén khí, phụ tùng, vật tư phục vụ cho ngành khai thác mỏ tại thị trường Việt Nam.', 'en-US' => 'LIEN AN JSC was founded in 2010. It is a leading professional supplier of hydraulic drilling rigs, air compressors, spare parts and materials for the mining industry in Vietnam.'],
            'about_intro_2' => ['vi' => 'Với phương châm UY TÍN – CHẤT LƯỢNG – HIỆU QUẢ, LIEN AN JSC cam kết cung cấp hàng hóa đúng chất lượng, xuất xứ và mang đến cho khách hàng sự lựa chọn, giải pháp tối ưu nhất.', 'en-US' => 'With the motto REPUTATION – QUALITY – EFFICIENCY, LIEN AN JSC commits to goods of the right quality and origin, and brings customers the best choices and solutions.'],
            'tab_drill' => ['vi' => 'Máy khoan', 'en-US' => 'Drilling rigs'],
            'tab_drill_parts' => ['vi' => 'Phụ tùng khoan', 'en-US' => 'Drilling parts'],
            'tab_compressor' => ['vi' => 'Máy nén khí', 'en-US' => 'Air compressors'],
            'tab_volvo' => ['vi' => 'Phụ tùng Volvo', 'en-US' => 'Volvo parts'],
            'tab_tires' => ['vi' => 'Lốp chuyên dụng', 'en-US' => 'Specialty tires'],
            'hydraulic_drill' => ['vi' => 'Máy khoan thủy lực', 'en-US' => 'Hydraulic drilling rigs'],
            'volvo_and_tires' => ['vi' => 'Phụ tùng Volvo & lốp', 'en-US' => 'Volvo parts & tires'],
            'volvo_tires_title' => ['vi' => 'Phụ tùng Volvo & lốp chuyên dụng', 'en-US' => 'Volvo parts & specialty tires'],
            'svc_auth_everdigm_epiroc' => ['vi' => 'Phân phối ủy quyền Hyundai Everdigm và Epiroc', 'en-US' => 'Authorized distributor of Hyundai Everdigm and Epiroc'],
            'svc_drill_types' => ['vi' => 'Máy khoan đập đỉnh, đập đáy, thăm dò địa chất', 'en-US' => 'Top-hammer, down-the-hole and exploration drilling rigs'],
            'svc_drill_parts_brands' => ['vi' => 'Phụ tùng Epiroc, Sandvik, Junjin (Soosan)', 'en-US' => 'Epiroc, Sandvik and Junjin (Soosan) spare parts'],
            'svc_drill_accessories' => ['vi' => 'Cần khoan, mũi khoan và phụ kiện khoan', 'en-US' => 'Drill rods, bits and drilling accessories'],
            'svc_bigstone' => ['vi' => 'Máy khoan tay khí nén Big Stone Korea', 'en-US' => 'Big Stone Korea pneumatic handheld drills'],
            'svc_stock_hanoi' => ['vi' => 'Kho sẵn tại Hà Nội, giao hàng toàn quốc', 'en-US' => 'Stock in Hanoi, nationwide delivery'],
            'svc_atlas_sullair' => ['vi' => 'Máy nén khí Atlas Copco và Sullair', 'en-US' => 'Atlas Copco and Sullair air compressors'],
            'svc_compressor_parts' => ['vi' => 'Phụ tùng máy nén di động và cố định', 'en-US' => 'Portable and stationary compressor parts'],
            'svc_oil_filter' => ['vi' => 'Dầu, lọc và cụm nén chính hãng', 'en-US' => 'Genuine oil, filters and air ends'],
            'svc_compressor_service' => ['vi' => 'Bảo dưỡng, bảo trì, đại tu máy nén khí', 'en-US' => 'Compressor maintenance, servicing and overhaul'],
            'svc_air_solutions' => ['vi' => 'Giải pháp khí nén cho mỏ và nhà máy', 'en-US' => 'Compressed-air solutions for mines and plants'],
            'svc_imported_origin' => ['vi' => 'Hàng nhập khẩu, đúng chất lượng xuất xứ', 'en-US' => 'Imported goods with verified origin and quality'],
            'svc_volvo_parts' => ['vi' => 'Phụ tùng chính hãng và OEM máy xây dựng Volvo', 'en-US' => 'Genuine and OEM parts for Volvo construction equipment'],
            'svc_volvo_machines' => ['vi' => 'Máy xúc đào, máy xúc lật, xe tải khung mềm', 'en-US' => 'Excavators, wheel loaders and articulated haulers'],
            'svc_techking' => ['vi' => 'Phân phối ủy quyền lốp Techking', 'en-US' => 'Authorized Techking tire distributor'],
            'svc_tire_types' => ['vi' => 'Lốp xe tải mỏ, xúc lật, xe cẩu và cảng', 'en-US' => 'Tires for mining trucks, loaders, cranes and ports'],
            'svc_tire_consult' => ['vi' => 'Tư vấn chủng loại theo điều kiện khai thác', 'en-US' => 'Tire advice based on operating conditions'],
            'svc_ship_hanoi' => ['vi' => 'Giao hàng từ kho Hà Nội', 'en-US' => 'Delivery from the Hanoi warehouse'],
            'svc_quote_contact' => ['vi' => 'Liên hệ báo giá', 'en-US' => 'Contact for a quote'],
            'cta_banner_alt' => ['vi' => 'Phụ tùng và thiết bị LIEN AN JSC tại Hà Nội', 'en-US' => 'LIEN AN JSC spare parts and equipment in Hanoi'],
            'consult_banner_alt' => ['vi' => 'Tư vấn thiết bị và phụ tùng LIEN AN', 'en-US' => 'LIEN AN equipment and spare-part consulting'],
            'buy_now' => ['vi' => 'Mua ngay', 'en-US' => 'Buy now'],
            'consult_product' => ['vi' => 'Tư vấn sản phẩm', 'en-US' => 'Product consultation'],
            'prev_image' => ['vi' => 'Ảnh trước', 'en-US' => 'Previous image'],
            'next_image' => ['vi' => 'Ảnh tiếp', 'en-US' => 'Next image'],
            'qty_minus' => ['vi' => 'Giảm số lượng', 'en-US' => 'Decrease quantity'],
            'qty_plus' => ['vi' => 'Tăng số lượng', 'en-US' => 'Increase quantity'],
            'product_list' => ['vi' => 'Danh sách', 'en-US' => 'List'],
            'variant_type' => ['vi' => 'Phân loại', 'en-US' => 'Option'],
            'showing_label' => ['vi' => 'Hiển thị', 'en-US' => 'Showing'],
            'grid_view' => ['vi' => 'Chế độ hiển thị lưới', 'en-US' => 'Grid view'],
            'cols_2' => ['vi' => '2 cột', 'en-US' => '2 columns'],
            'cols_3' => ['vi' => '3 cột', 'en-US' => '3 columns'],
            'cols_4' => ['vi' => '4 cột', 'en-US' => '4 columns'],
            'product_pagination' => ['vi' => 'Phân trang sản phẩm', 'en-US' => 'Product pagination'],
            'found_products' => ['vi' => 'Tìm thấy', 'en-US' => 'Found'],
            'for_keyword' => ['vi' => 'cho từ khóa', 'en-US' => 'for keyword'],
            'there_are' => ['vi' => 'Có', 'en-US' => 'There are'],
            'matching_keyword' => ['vi' => 'sản phẩm phù hợp với từ khóa', 'en-US' => 'products matching the keyword'],
            'share_facebook' => ['vi' => 'Chia sẻ lên Facebook', 'en-US' => 'Share on Facebook'],
            'share_pinterest' => ['vi' => 'Chia sẻ lên Pinterest', 'en-US' => 'Share on Pinterest'],
            'share_twitter' => ['vi' => 'Chia sẻ lên Twitter', 'en-US' => 'Share on Twitter'],
            'featured_project_list' => ['vi' => 'Danh sách dự án tiêu biểu', 'en-US' => 'Featured project list'],
            'view_large_image' => ['vi' => 'Xem ảnh lớn', 'en-US' => 'View large image'],
            'view_zoom_image' => ['vi' => 'Xem ảnh phóng to', 'en-US' => 'View zoomed image'],
            'project_gallery' => ['vi' => 'Thư viện ảnh dự án', 'en-US' => 'Project photo gallery'],
            'quote_register' => ['vi' => 'Đăng ký nhận báo giá', 'en-US' => 'Request a quotation'],
            'delete' => ['vi' => 'Xóa', 'en-US' => 'Remove'],
            'checkout_complete' => ['vi' => 'Hoàn tất đơn hàng của bạn', 'en-US' => 'Complete your order'],
            'checkout_need_products' => ['vi' => 'Bạn cần thêm sản phẩm trước khi thanh toán.', 'en-US' => 'Please add products before checkout.'],
            'enter_full_name' => ['vi' => 'Nhập họ và tên', 'en-US' => 'Enter full name'],
            'enter_phone' => ['vi' => 'Nhập số điện thoại', 'en-US' => 'Enter phone number'],
            'enter_email' => ['vi' => 'Nhập email', 'en-US' => 'Enter email'],
            'shipping_address' => ['vi' => 'Địa chỉ nhận hàng', 'en-US' => 'Shipping address'],
            'address_placeholder' => ['vi' => 'Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành', 'en-US' => 'House number, street, ward, district, city'],
            'order_note' => ['vi' => 'Ghi chú đơn hàng', 'en-US' => 'Order note'],
            'note_optional' => ['vi' => 'Ghi chú thêm (không bắt buộc)', 'en-US' => 'Additional note (optional)'],
            'subtotal' => ['vi' => 'Tạm tính', 'en-US' => 'Subtotal'],
            'shipping_fee' => ['vi' => 'Phí ship ước tính', 'en-US' => 'Estimated shipping fee'],
            'grand_total' => ['vi' => 'Tổng cộng', 'en-US' => 'Grand total'],
            'order_thanks' => ['vi' => 'Cảm ơn bạn đã tin tưởng và đặt hàng tại cửa hàng của chúng tôi.', 'en-US' => 'Thank you for trusting us and placing an order.'],
            'order_recorded' => ['vi' => 'Đơn hàng đã được ghi nhận, bộ phận chăm sóc khách hàng sẽ liên hệ xác nhận trong thời gian sớm nhất.', 'en-US' => 'Your order has been recorded. Customer care will contact you shortly to confirm.'],
            'order_follow' => ['vi' => 'Bạn có thể theo dõi đơn hàng trong mục tài khoản hoặc kiểm tra email/số điện thoại để nhận thông tin cập nhật.', 'en-US' => 'You can track the order in your account or check email/phone for updates.'],
            'print_invoice' => ['vi' => 'In hóa đơn', 'en-US' => 'Print invoice'],
            'happy_shopping' => ['vi' => 'Chúc bạn một ngày mua sắm vui vẻ.', 'en-US' => 'Have a pleasant shopping day.'],
            'process_empty' => ['vi' => 'Chưa có dữ liệu quy trình. Vui lòng cập nhật trong trang quản trị.', 'en-US' => 'No process data yet. Please update it in the admin panel.'],
            'how_we_work' => ['vi' => 'Cách chúng tôi làm việc', 'en-US' => 'How we work'],
            'view_more' => ['vi' => 'Xem thêm', 'en-US' => 'View more'],
            'product_categories' => ['vi' => 'Danh mục sản phẩm', 'en-US' => 'Product categories'],
            'no_products' => ['vi' => 'Chưa có sản phẩm.', 'en-US' => 'No products yet.'],
            'no_products_match' => ['vi' => 'Không có sản phẩm nào phù hợp.', 'en-US' => 'No matching products.'],
            'no_products_found_match' => ['vi' => 'Không tìm thấy sản phẩm phù hợp', 'en-US' => 'No matching products found'],
            'viewing_tag' => ['vi' => 'Tag đang xem', 'en-US' => 'Viewing tag'],
            'no_posts_for_tag' => ['vi' => 'Chưa có bài viết cho tag này.', 'en-US' => 'No posts for this tag.'],
            'collapse' => ['vi' => 'Thu gọn', 'en-US' => 'Collapse'],
            'content_updating' => ['vi' => 'Nội dung đang được cập nhật', 'en-US' => 'Content is being updated'],
            'featured_products_list' => ['vi' => 'Danh sách Sản phẩm nổi bật', 'en-US' => 'Featured product list'],
            'service_posts' => ['vi' => 'Bài viết dịch vụ', 'en-US' => 'Service articles'],
            'book_consult' => ['vi' => 'Đặt lịch tư vấn', 'en-US' => 'Book a consultation'],
            'book_consult_desc' => ['vi' => 'Để lại thông tin — chúng tôi sẽ gọi lại và tư vấn riêng cho bạn.', 'en-US' => 'Leave your details — we will call back and advise you.'],
            'full_name_required' => ['vi' => 'Họ và tên *', 'en-US' => 'Full name *'],
            'phone_required_star' => ['vi' => 'Số điện thoại *', 'en-US' => 'Phone number *'],
            'email_optional' => ['vi' => 'Email (tuỳ chọn)', 'en-US' => 'Email (optional)'],
            'consult_placeholder' => ['vi' => 'Bạn muốn tư vấn điều gì? (tuỳ chọn)', 'en-US' => 'What would you like advice on? (optional)'],
            'privacy_note' => ['vi' => 'Thông tin của bạn được bảo mật tuyệt đối.', 'en-US' => 'Your information is kept strictly confidential.'],
            'phone_short' => ['vi' => 'SĐT', 'en-US' => 'Tel'],
            'message' => ['vi' => 'Lời nhắn', 'en-US' => 'Message'],
            'send' => ['vi' => 'Gửi', 'en-US' => 'Send'],
            'news_updates' => ['vi' => 'Tin tức cập nhật', 'en-US' => 'Latest news updates'],
            'tags' => ['vi' => 'Tags', 'en-US' => 'Tags'],
        ];
    }

    private function cmsStrings()
    {
        $map = [
            'Hàng đúng xuất xứ' => 'Genuine origin',
            'Cam kết cung cấp hàng hóa đúng chất lượng, nguồn gốc và xuất xứ.' => 'We commit to goods of the right quality, origin and source.',
            'Phân phối ủy quyền' => 'Authorized distribution',
            'Phân phối ủy quyền máy khoan Hyundai Everdigm, Epiroc và lốp Techking.' => 'Authorized distributor of Hyundai Everdigm, Epiroc drilling rigs and Techking tires.',
            'Kho sẵn tại Hà Nội' => 'Stock available in Hanoi',
            'Phụ tùng, cần mũi khoan và lốp chuyên dụng luôn sẵn sàng giao hàng.' => 'Spare parts, drill rods, bits and specialty tires are ready for delivery.',
            'Kỹ thuật bảo trì' => 'Maintenance engineering',
            'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì máy nén khí Atlas Copco.' => 'Our technical team supports Atlas Copco compressor maintenance and servicing.',
            'Giải pháp theo ngành' => 'Industry solutions',
            'Tư vấn thiết bị, phụ tùng phù hợp mỏ, xi măng, cảng và công nghiệp.' => 'Advice on equipment and parts for mining, cement, ports and industry.',
            'Bảo hành đồng hành' => 'Warranty support',
            'Dịch vụ sau bán hàng' => 'After-sales service',
            'Đồng hành cùng khách hàng với chính sách linh hoạt và hỗ trợ kỹ thuật lâu dài.' => 'We stay with customers through flexible policies and long-term technical support.',
            'Tiếp nhận nhu cầu' => 'Receive the request',
            'Tiếp nhận model máy, mã phụ tùng hoặc yêu cầu thiết bị từ khách hàng.' => 'Receive the machine model, part code or equipment request from the customer.',
            'Tư vấn và báo giá' => 'Advice and quotation',
            'Tư vấn hàng chính hãng hoặc OEM phù hợp, báo giá rõ ràng theo từng hạng mục.' => 'Advise genuine or suitable OEM goods with a clear quotation for each item.',
            'Xuất kho và giao hàng' => 'Warehouse dispatch and delivery',
            'Chuẩn bị hàng tại kho Hà Nội, giao toàn quốc cho mỏ, nhà máy và công trình.' => 'Prepare goods at the Hanoi warehouse and deliver nationwide to mines, plants and sites.',
            'Hỗ trợ sau bán hàng' => 'After-sales support',
            'Hướng dẫn sử dụng, bảo trì và hỗ trợ kỹ thuật sau khi bàn giao.' => 'Provide usage guidance, maintenance and technical support after handover.',
            'Phụ tùng máy khoan thủy lực' => 'Hydraulic drilling spare parts',
            'Cung cấp phụ tùng các dòng máy khoan xoay, đập đỉnh hiệu Epiroc, Sandvik, Junjin.' => 'Supply spare parts for rotary and top-hammer drilling rigs from Epiroc, Sandvik and Junjin.',
            'Máy nén khí công nghiệp' => 'Industrial air compressors',
            'Giải pháp khí nén Atlas Copco và Sullair cho ngành công nghiệp và khai thác mỏ.' => 'Atlas Copco and Sullair compressed-air solutions for industry and mining.',
            'Phụ tùng máy xây dựng Volvo' => 'Volvo construction equipment parts',
            'Phụ tùng chính hãng và OEM cho máy xúc đào, máy xúc lật và xe tải khung mềm Volvo.' => 'Genuine and OEM parts for Volvo excavators, wheel loaders and articulated haulers.',
            'Bảo trì và đại tu máy nén khí' => 'Compressor maintenance and overhaul',
            'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì các dòng máy nén khí Atlas Copco.' => 'Our technical team supports maintenance of Atlas Copco air compressors.',
            'Năm thành lập' => 'Year founded',
            'Năm kinh nghiệm' => 'Years of experience',
            'Nhóm sản phẩm chính' => 'Main product groups',
            'Cơ sở tại Hà Nội' => 'Facilities in Hanoi',
            'Giám đốc' => 'Director',
            'Kỹ thuật máy khoan thủy lực' => 'Hydraulic drilling technician',
            'Kinh doanh phụ tùng máy khoan' => 'Drilling spare-parts sales',
            'Kỹ thuật máy nén khí' => 'Air compressor technician',
            'Quản lý kho phụ tùng' => 'Spare-parts warehouse manager',
            'Chăm sóc khách hàng' => 'Customer care',
            'Kỹ thuật bảo hành' => 'Warranty technician',
            'Hướng dẫn thanh toán' => 'Payment guide',
            'Chính sách bảo hành' => 'Warranty policy',
            'Giới thiệu' => 'About us',
            'Trưởng phòng kinh doanh' => 'Sales manager',
            'Phụ tùng máy khoan Epiroc' => 'Epiroc drilling spare parts',
            'Phụ tùng máy khoan Sandvik' => 'Sandvik drilling spare parts',
            'Phụ tùng máy khoan Junjin' => 'Junjin drilling spare parts',
            'Máy khoan thủy lực Hyundai Everdigm' => 'Hyundai Everdigm hydraulic drilling rigs',
            'Máy khoan cầm tay Big Stone Korea' => 'Big Stone Korea handheld drills',
            'Bàn giao lốp Techking cho dự án Hạ Long Xanh' => 'Techking tire handover for the Ha Long Xanh project',
            'Giao lốp xe tải mỏ Techking về Quảng Ninh' => 'Techking mining truck tires delivered to Quang Ninh',
            'Vật tư máy khoan Junjin cho nhà máy xi măng' => 'Junjin drilling supplies for a cement plant',
            'Cụm nén khí Atlas Copco tại Hà Nam' => 'Atlas Copco air end in Ha Nam',
            'Kỹ sư mỏ đá' => 'Quarry engineer',
            'Quản đốc nhà máy xi măng' => 'Cement plant supervisor',
            'Phụ trách thiết bị cảng' => 'Port equipment supervisor',
            'LIEN AN JSC cung cấp phụ tùng máy khoan đúng mã, giao nhanh. Hàng rõ xuất xứ, hỗ trợ kỹ thuật kịp thời.' => 'LIEN AN JSC supplies the right drilling spare parts with fast delivery, clear origin and timely technical support.',
            'Phụ tùng máy nén khí Atlas Copco sẵn kho, đội kỹ thuật hỗ trợ bảo trì tại nhà máy rất chuyên nghiệp.' => 'Atlas Copco compressor parts are in stock, and the technical team provides professional on-site maintenance.',
            'Lốp Techking giao đúng chủng loại, tư vấn cỡ lốp phù hợp xe nâng container và xe cẩu.' => 'Techking tires were delivered in the right type, with advice on sizes for container handlers and cranes.',
            'Lốp xúc lật Techking MATE E3L3 26.5R25 về kho Hà Nội' => 'Techking MATE E3L3 26.5R25 loader tires arrived at the Hanoi warehouse',
            'Lốp xúc lật Techking MATE E3L3 26.5R25 với gai sâu hơn, chống mài mòn tốt, đã về kho Hà Nội.' => 'Techking MATE E3L3 26.5R25 loader tires with deeper tread and better wear resistance have arrived in Hanoi.',
            'Giao lốp xe tải mỏ Techking 14.00R25 cho khách hàng miền Trung' => 'Techking 14.00R25 mining truck tires delivered to a Central Vietnam customer',
            'Lốp xe tải mỏ Techking 14.00R25 ETRT9, E4 dùng cho xe Howo vận chuyển đất đá tại mỏ lộ thiên.' => 'Techking 14.00R25 ETRT9, E4 mining truck tires for Howo trucks hauling rock at open-pit mines.',
            'Giao lốp xe nâng container Techking TKPORTH II 18.00-25' => 'Techking TKPORTH II 18.00-25 container handler tires delivered',
            'Lốp Techking TKPORTH II 18.00-25 chuyên dùng cho xe nâng container tại cảng biển.' => 'Techking TKPORTH II 18.00-25 tires designed for container handlers at seaports.',
            'Bàn giao lốp cẩu thủy lực Techking Crane M1' => 'Techking Crane M1 hydraulic crane tires handed over',
            'Bàn giao lốp cẩu thủy lực Techking TK 325/95R24 Crane M1 cho khách hàng tại miền Trung.' => 'Techking TK 325/95R24 Crane M1 hydraulic crane tires handed over to a Central Vietnam customer.',
            'Giao vật tư khoan thủy lực Junjin cho nhà máy xi măng' => 'Junjin hydraulic drilling supplies delivered to a cement plant',
            'Giao vật tư khoan thủy lực Junjin (Soosan) cho khách hàng mỏ đá thuộc công ty sản xuất xi măng.' => 'Junjin (Soosan) hydraulic drilling supplies delivered to a quarry customer of a cement producer.',
            'Cung cấp và lắp đặt cụm đầu nén máy nén khí Atlas Copco' => 'Supply and installation of an Atlas Copco compressor air end',
            'LIEN AN JSC cung cấp và lắp đặt cụm đầu nén cho máy nén khí không dầu Atlas Copco.' => 'LIEN AN JSC supplied and installed an air end for an Atlas Copco oil-free compressor.',
            'Đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì các dòng máy nén khí Atlas Copco.' => 'Our technical team supports maintenance of Atlas Copco air compressors.',
            'Máy khoan thuỷ lực Hyundai Everdigm' => 'Hyundai Everdigm hydraulic drilling rigs',
            'Phụ tùng máy xây dựng VOLVO' => 'VOLVO construction equipment parts',
            'Phụ tùng máy khoan thuỷ lực' => 'Hydraulic drilling spare parts',
            'Máy nén khí công nghiệp SULLAIR' => 'SULLAIR industrial air compressors',
            'Phụ tùng máy nén khí Atlas Copco' => 'Atlas Copco air compressor parts',
            'Máy khoan cầm tay khí nén BIG STONE KOREA' => 'BIG STONE KOREA pneumatic handheld drills',
            'Máy khoan đập đỉnh' => 'Top-hammer drilling rigs',
            'Máy khoan đập đáy' => 'Down-the-hole drilling rigs',
            'Máy khoan thăm dò địa chất' => 'Geological exploration drills',
            'Phụ kiện khoan' => 'Drilling accessories',
            'Phụ tùng Volvo' => 'Volvo parts',
            'Phụ tùng Epiroc' => 'Epiroc parts',
            'Phụ tùng Sandvik' => 'Sandvik parts',
            'Phụ tùng Soosan CMS Junjin' => 'Soosan CMS Junjin parts',
            'Máy nén khí di động' => 'Portable air compressors',
            'Máy nén khí công nghiệp' => 'Industrial air compressors',
            'Phụ tùng máy nén di động' => 'Portable compressor parts',
            'Phụ tùng máy nén cố định' => 'Stationary compressor parts',
            'Máy khoan cầm tay' => 'Handheld drills',
            'Tin tức' => 'News',
            'Máy khoan đập đỉnh HYUNDAI EVERDIGM -Model T400' => 'HYUNDAI EVERDIGM top-hammer drill - Model T400',
            'Máy khoan đập đáy HYUNDAI EVERDIGM-Model D700' => 'HYUNDAI EVERDIGM down-the-hole drill - Model D700',
            'Máy khoan đập đỉnh HYUNDAI EVERDIGM-Model T 500' => 'HYUNDAI EVERDIGM top-hammer drill - Model T 500',
            'Máy khoan đập đỉnh HYUNDAI EVERDIGM MODE T450' => 'HYUNDAI EVERDIGM top-hammer drill MODEL T450',
            'Máy khoan thăm dò địa chất HYUNDAI EVERDIGM-model ECR18' => 'HYUNDAI EVERDIGM geological exploration drill - model ECR18',
            'Phụ tùng máy khoan Sanvik' => 'Sandvik drilling spare parts',
            'Phụ tùng máy khoan SOOSAN CMS (JUNJIN / Hàn Quốc)' => 'SOOSAN CMS drilling spare parts (JUNJIN / Korea)',
            'Máy nén khí di động Sullair' => 'Sullair portable air compressor',
            'Máy nén khí công nghiệp Sullair' => 'Sullair industrial air compressor',
            'Phụ tùng máy nén khí di động (diesel) Atlas Copco' => 'Atlas Copco portable (diesel) compressor parts',
            'Phụ tùng máy nén cố định Atlas Copco' => 'Atlas Copco stationary compressor parts',
            'LIEN AN JSC thăm và làm việc với hãng máy khoan KOKEN Nhật Bản' => 'LIEN AN JSC visits and works with Japanese drilling manufacturer KOKEN',
            'Công ty CP Thiết bị và Phụ tùng Liên An thăm và làm việc với hãng sản xuất máy khoan KOKEN BORING MACHINE CO., LTD tại Tokyo, Nhật Bản.' => 'Lien An Equipment and Parts JSC visited and worked with drilling manufacturer KOKEN BORING MACHINE CO., LTD in Tokyo, Japan.',
            'LIEN AN JSC thăm nhà máy sản xuất lốp Techking Trung Quốc' => 'LIEN AN JSC visits the Techking tire factory in China',
            'Đoàn cán bộ Liên An thăm và làm việc với nhà sản xuất lốp Techking tại Thanh Đảo, Trung Quốc.' => 'The Lien An team visited and worked with tire manufacturer Techking in Qingdao, China.',
            'Bàn giao 210 bộ lốp xe tải mỏ Techking ETRT9 14.00R25' => 'Handover of 210 sets of Techking ETRT9 14.00R25 mining truck tires',
            'LIEN AN JSC bàn giao 02 container lốp xe tải mỏ Techking ETRT9 14.00R25 cho dự án Hạ Long Xanh.' => 'LIEN AN JSC handed over 2 containers of Techking ETRT9 14.00R25 mining truck tires for the Ha Long Xanh project.',
            'Giao vật tư máy khoan Junjin Soosan cho nhà máy xi măng' => 'Junjin Soosan drilling supplies delivered to a cement plant',
            'Vật tư chính hãng máy khoan thủy lực Junjin (Soosan) được Liên An nhập khẩu trực tiếp và phân phối tại Việt Nam.' => 'Genuine Junjin (Soosan) hydraulic drilling supplies are imported directly and distributed in Vietnam by Lien An.',
            'Hướng dẫn thanh toán' => 'Payment guide',
            'Chính sách bảo hành' => 'Warranty policy',
            'Hướng dẫn thanh toán LIEN AN JSC' => 'LIEN AN JSC payment guide',
            'Chính sách bảo hành LIEN AN JSC' => 'LIEN AN JSC warranty policy',
            'LIEN AN JSC – Uy tín, chất lượng, hiệu quả' => 'LIEN AN JSC – Reputation, quality, efficiency',
            'Nhà cung cấp máy khoan thủy lực, máy nén khí, phụ tùng và vật tư cho ngành khai thác khoáng sản và công nghiệp tại Việt Nam.' => 'Supplier of hydraulic drilling rigs, air compressors, spare parts and materials for mining and industry in Vietnam.',
            'Phân phối ủy quyền Hyundai Everdigm, Epiroc, Techking' => 'Authorized distributor of Hyundai Everdigm, Epiroc and Techking',
            'Phụ tùng chính hãng Atlas Copco, Sandvik, Junjin, Volvo. Kho sẵn tại Hà Nội, giao hàng toàn quốc.' => 'Genuine Atlas Copco, Sandvik, Junjin and Volvo parts. Stock in Hanoi, nationwide delivery.',
            'LIEN AN JSC được thành lập từ năm 2010. Nhà cung cấp máy khoan thủy lực, máy nén khí, phụ tùng và vật tư cho ngành khai thác mỏ và công nghiệp. Phương châm: UY TÍN – CHẤT LƯỢNG – HIỆU QUẢ.' => 'LIEN AN JSC was founded in 2010. Supplier of hydraulic drilling rigs, air compressors, spare parts and materials for mining and industry. Motto: REPUTATION – QUALITY – EFFICIENCY.',
            'Công ty Cổ phần Thiết bị và Phụ tùng Liên An cung cấp máy khoan thủy lực, máy nén khí, phụ tùng và lốp chuyên dụng cho ngành khai thác mỏ và công nghiệp.' => 'Lien An Equipment and Parts Joint Stock Company supplies hydraulic drilling rigs, air compressors, spare parts and specialty tires for mining and industry.',
            'Số 423 Đường Minh Khai, Phường Vĩnh Tuy, TP Hà Nội, Việt Nam' => 'No. 423 Minh Khai Street, Vinh Tuy Ward, Hanoi, Vietnam',
            'Số 423 Đường Minh Khai, Phường Vĩnh Tuy, TP Hà Nội' => 'No. 423 Minh Khai Street, Vinh Tuy Ward, Hanoi',
            'Số nhà 18, Ngõ 210, Đường Tân Mai, Phường Hoàng Mai, TP Hà Nội, Việt Nam' => 'No. 18, Alley 210, Tan Mai Street, Hoang Mai Ward, Hanoi, Vietnam',
            'Tất cả sản phẩm' => 'All products',
        ];

        $tables = [
            'why_chooses' => ['title', 'description'],
            'process_steps' => ['title', 'description'],
            'about_highlights' => ['title', 'description'],
            'about_stats' => ['label'],
            'faqs' => ['question', 'answer'],
            'founders' => ['position'],
            'page_contents' => ['title', 'description'],
        ];

        foreach ($tables as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (DB::table($table)->get() as $row) {
                foreach ($columns as $column) {
                    $raw = trim(html_entity_decode(strip_tags($this->plainCmsValue($row->{$column} ?? '')), ENT_QUOTES, 'UTF-8'));
                    if ($raw === '' || isset($map[$raw])) {
                        continue;
                    }
                    $map[$raw] = $raw;
                }
            }
        }

        $faqEn = [
            'LIEN AN JSC cung cấp những sản phẩm nào?' => 'What products does LIEN AN JSC supply?',
            'Làm sao để nhận báo giá?' => 'How can I get a quotation?',
            'Hàng có sẵn tại kho Hà Nội không?' => 'Are goods available at the Hanoi warehouse?',
            'LIEN AN JSC phân phối những thương hiệu nào?' => 'Which brands does LIEN AN JSC distribute?',
            'Có hỗ trợ bảo trì máy nén khí không?' => 'Do you support air compressor maintenance?',
            'Cam kết chất lượng như thế nào?' => 'How do you commit to quality?',
            'LIEN AN JSC cung cấp máy khoan thủy lực, phụ tùng máy khoan Epiroc – Sandvik – Junjin, máy nén khí Atlas Copco và Sullair, phụ tùng Volvo, máy khoan tay Big Stone Korea và lốp chuyên dụng Techking.' => 'LIEN AN JSC supplies hydraulic drilling rigs, Epiroc – Sandvik – Junjin drilling spare parts, Atlas Copco and Sullair air compressors, Volvo parts, Big Stone Korea handheld drills and Techking specialty tires.',
            'Gửi model máy, mã phụ tùng hoặc nhu cầu thiết bị qua form liên hệ, Zalo 0903 246 456 hoặc email Nhubien@lienan.com.vn. LIEN AN JSC tư vấn và báo giá theo từng hạng mục.' => 'Send the machine model, part code or equipment need via the contact form, Zalo 0903 246 456 or email Nhubien@lienan.com.vn. LIEN AN JSC will advise and quote each item.',
            'Nhiều dòng phụ tùng máy khoan, máy nén khí và lốp chuyên dụng luôn có sẵn tại kho Hà Nội để giao nhanh cho khách hàng.' => 'Many drilling spare parts, air compressor parts and specialty tires are stocked in Hanoi for fast delivery.',
            'Chúng tôi phân phối ủy quyền Hyundai Everdigm, Epiroc, Techking và cung cấp phụ tùng Sandvik, Junjin (Soosan), Atlas Copco, Ingersoll-Rand, Volvo, Sullair, Big Stone Korea.' => 'We are an authorized distributor of Hyundai Everdigm, Epiroc and Techking, and supply Sandvik, Junjin (Soosan), Atlas Copco, Ingersoll-Rand, Volvo, Sullair and Big Stone Korea parts.',
            'Có. Bên cạnh phụ tùng chính hãng Atlas Copco, LIEN AN JSC có đội ngũ kỹ thuật hỗ trợ bảo dưỡng, bảo trì và đại tu máy nén khí.' => 'Yes. Alongside genuine Atlas Copco spare parts, LIEN AN JSC has a technical team for compressor maintenance, servicing and overhaul.',
            'LIEN AN JSC cam kết cung cấp hàng hóa đúng chất lượng, xuất xứ, với phương châm UY TÍN – CHẤT LƯỢNG – HIỆU QUẢ và dịch vụ sau bán hàng.' => 'LIEN AN JSC commits to goods of the right quality and origin, with the motto REPUTATION – QUALITY – EFFICIENCY and after-sales service.',
        ];
        foreach ($faqEn as $vi => $en) {
            $map[$vi] = $en;
        }

        foreach ($this->productAndBlogHtmlStrings() as $vi => $en) {
            $map[$vi] = $en;
        }

        return $map;
    }

    private function updateEnglishPages()
    {
        if (!Schema::hasTable('page_contents')) {
            return;
        }
        $pages = [
            'gioi-thieu' => [
                'title' => 'About us',
                'description' => '<p><strong>LIEN AN JSC</strong> was founded in 2010. It is a leading professional supplier of hydraulic drilling rigs, air compressors, spare parts and materials for the mining industry in Vietnam.</p><p>With the motto REPUTATION – QUALITY – EFFICIENCY, LIEN AN JSC commits to goods of the right quality and origin, and supports customers with after-sales service.</p>',
                'content' => '<p><strong>LIEN AN JSC</strong> was founded in 2010. It is a leading professional supplier of hydraulic drilling rigs, air compressors, spare parts and materials for the mining industry in Vietnam.</p><ul><li>Authorized distributor of HYUNDAI EVERDIGM hydraulic drilling rigs and drilling accessories (Korea).</li><li>Authorized distributor of Epiroc drilling rigs and accessories.</li><li>Authorized distributor of Techking tires (China).</li><li>Spare parts and accessories for EPIROC, SANDVIK and JUNJIN (SOOSAN) drilling rigs.</li><li>Spare parts and maintenance for ATLAS COPCO and INGERSOLL-RAND industrial compressors.</li><li>Genuine and OEM parts for VOLVO heavy equipment.</li><li>BIG STONE KOREA pneumatic handheld drills (OEM for SANDVIK, TOYO, FURUKAWA).</li><li>Compressed-air solutions for industry and mining from SULLAIR (USA) and ATLAS COPCO.</li></ul><p>With long experience in these fields and the motto <strong>REPUTATION – QUALITY – EFFICIENCY</strong>, our mission is to bring customers the best choices and solutions. LIEN AN JSC always guarantees goods of the right quality and origin. We are proud of our professional working style and flexible policies aimed at long-term customer benefit.</p>',
            ],
            'huong-dan-thanh-toan' => [
                'title' => 'Payment guide',
                'description' => 'LIEN AN JSC payment guide',
                'content' => '<p>LIEN AN JSC accepts payment according to the agreed quotation and contract.</p><ul><li>Bank transfer using the details on the invoice.</li><li>Cash on delivery for some inner-city Hanoi orders after sales confirmation.</li><li>Full VAT invoices as required.</li></ul><p>Quotation and payment contact: 0903 246 456 or Nhubien@lienan.com.vn.</p>',
            ],
            'chinh-sach-bao-hanh' => [
                'title' => 'Warranty policy',
                'description' => 'LIEN AN JSC warranty policy',
                'content' => '<p>LIEN AN JSC warranties drilling rigs, air compressors, spare parts and specialty tires according to manufacturer policy and the conditions stated on the invoice.</p><ul><li>The product is the correct type and part code and still within the warranty period.</li><li>Technical faults covered by the manufacturer or distributor warranty.</li><li>Warranty does not apply to damage caused by misuse, impact, unauthorized repair or expired warranty.</li></ul><p>Warranty support: 0903 246 456 or 024 3628 8506. Address: 423 Minh Khai Street, Vinh Tuy Ward, Hanoi.</p>',
            ],
        ];
        foreach ($pages as $slug => $data) {
            DB::table('page_contents')->where('slug', $slug)->where('language', 'en-US')->update($data);
        }
    }

    private function updateMultilingualJson()
    {
        $maps = $this->cmsStrings();
        $tables = [
            'product_category' => ['name'],
            'product_type' => ['name'],
            'blog_category' => ['name'],
            'products' => ['description', 'content'],
            'blogs' => ['title', 'description', 'content'],
        ];
        foreach ($tables as $table => $columns) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach (DB::table($table)->get() as $row) {
                $update = [];
                foreach ($columns as $column) {
                    $raw = $row->{$column} ?? '';
                    $decoded = json_decode($raw, true);
                    if (!is_array($decoded)) {
                        continue;
                    }
                    $vi = '';
                    $hasEn = false;
                    foreach ($decoded as $item) {
                        if (($item['lang_code'] ?? '') === 'vi') {
                            $vi = $item['content'] ?? '';
                        }
                        if (($item['lang_code'] ?? '') === 'en-US') {
                            $hasEn = true;
                        }
                    }
                    if ($vi === '' || $hasEn || empty($maps[$vi]) || $maps[$vi] === $vi) {
                        continue;
                    }
                    $decoded[] = ['lang_code' => 'en-US', 'content' => $maps[$vi]];
                    $update[$column] = json_encode($decoded, JSON_UNESCAPED_UNICODE);
                }
                if ($update) {
                    DB::table($table)->where('id', $row->id)->update($update);
                }
            }
        }
    }

    private function productAndBlogHtmlStrings()
    {
        $quote = 'Sản phẩm được LIEN AN JSC cung cấp. Liên hệ 0903 246 456 để nhận báo giá.';
        $quoteEn = 'Products supplied by LIEN AN JSC. Contact 0903 246 456 for a quotation.';
        $specs = 'THÔNG SỐ KỸ THUẬT CƠ BẢN';
        $specsEn = 'BASIC SPECIFICATIONS';

        return [
            'Máy khoan thuỷ lực đập đỉnh hiệu Hyundai Everdigm model T400 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ Hàn Quốc, đường kính lỗ khoan 64-102 mm, động cơ Diesel Cummins bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp công trình xây dựng, khoan đá.' => 'Hyundai Everdigm T400 is a Korean top-hammer rock drill with a durable Cummins diesel engine, 64-102 mm hole diameter, flexible operation and low running and maintenance costs. Suitable for construction and rock drilling.',
            'Máy khoan thủy lực đập đáy Hyundai Everdigm D700, sản xuất tại Hàn Quốc, trang bị động cơ CAT, đường kính lỗ khoan lên đến 178 mm. Ứng dụng cho các mỏ, khai trường rộng lớn.' => 'Hyundai Everdigm D700 down-the-hole hydraulic drill, made in Korea, with a CAT engine and hole diameter up to 178 mm. Used in large mines and quarries.',
            'Máy khoan thủy lực đập đỉnh Hyundai Everdigm T500, xuất xứ Hàn Quốc, đường kính lỗ khoan 64-127 mm, phù hợp khai thác mỏ, công trình xây dựng và khoan đá.' => 'Hyundai Everdigm T500 top-hammer hydraulic drill, made in Korea, 64-127 mm hole diameter, suitable for mining, construction and rock drilling.',
            'Máy khoan thủy lực đập đỉnh Hyundai Everdigm T450, xuất xứ Hàn Quốc, đường kính lỗ khoan 64-112 mm, động cơ Cummins hoặc CAT, phù hợp khai thác mỏ và công trình xây dựng.' => 'Hyundai Everdigm T450 top-hammer hydraulic drill, made in Korea, 64-112 mm hole diameter, Cummins or CAT engine, suitable for mining and construction.',
            'Máy khoan thăm dò, lấy mẫu địa chất Hyundai Everdigm ECR18, sản xuất tại Hàn Quốc, độ sâu khoan hơn 2.000 mét.' => 'Hyundai Everdigm ECR18 geological exploration and sampling drill, made in Korea, drilling depth over 2,000 metres.',
            'Phụ kiện khoan: cần khoan, mũi khoan, chuôi búa được sản xuất và quản lý chất lượng theo tiêu chuẩn nhà sản xuất Hyundai Everdigm (Hàn Quốc).' => 'Drilling accessories: rods, bits and shank adapters manufactured and quality-controlled to Hyundai Everdigm (Korea) standards.',
            'Phụ tùng chính hãng hiệu Volvo, nguồn gốc xuất xứ rõ ràng. Cam kết đúng chất lượng, xuất xứ.' => 'Genuine Volvo spare parts with clear origin. Committed to the right quality and origin.',
            'Phụ tùng chính hãng Epiroc, có nguồn gốc, xuất xứ rõ ràng.' => 'Genuine Epiroc spare parts with clear origin.',
            'Phụ tùng chính hãng Sandvik, được LIEN AN JSC nhập khẩu trực tiếp, có nguồn gốc, xuất xứ rõ ràng.' => 'Genuine Sandvik spare parts imported directly by LIEN AN JSC, with clear origin.',
            'Phụ tùng máy khoan thủy lực đập đỉnh SOOSAN CMS (JUNJIN), dễ vận hành và bảo dưỡng. Búa khoan hoạt động năng suất và hiệu quả.' => 'SOOSAN CMS (JUNJIN) top-hammer hydraulic drilling spare parts, easy to operate and maintain. The drill hammer works productively and efficiently.',
            'SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho may mặc, dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ.' => 'SULLAIR is a US air-compressor manufacturer supplying air for garments, pharmaceuticals, food and beverage, construction and mining.',
            'Máy nén khí công nghiệp Sullair, dòng cố định trục vít Series WS, LS phục vụ nhà máy và hệ thống khí nén.' => 'Sullair industrial air compressors, stationary screw Series WS and LS for plants and compressed-air systems.',
            'Phụ tùng máy nén khí di động Atlas Copco, máy nén khí chạy bằng động cơ diesel hoặc động cơ điện phục vụ ngành khai thác mỏ.' => 'Atlas Copco portable compressor parts for diesel or electric compressors used in mining.',
            'Máy nén khí hiệu Atlas Copco là nhà sản xuất hàng đầu về khí nén. Ứng dụng cho các ngành công nghiệp nặng, công nghiệp chế biến, khai thác mỏ.' => 'Atlas Copco is a leading compressed-air manufacturer. Used in heavy industry, processing and mining.',
            'Máy khoan cầm tay khí nén BIG STONE KOREA, dùng trong khai thác mỏ và công trình. Liên hệ LIEN AN JSC để được tư vấn model và báo giá.' => 'BIG STONE KOREA pneumatic handheld drills for mining and construction. Contact LIEN AN JSC for model advice and a quotation.',
            'Công ty CP Thiết bị và Phụ tùng Liên An thăm và làm việc với hãng sản xuất máy khoan KOKEN tại Tokyo, Nhật Bản.' => 'Lien An Equipment and Parts JSC visited drilling manufacturer KOKEN in Tokyo, Japan.',
            'máy khoan' => 'drilling rig',
            'lốp chuyên dụng' => 'specialty tires',
            'lốp xe tải mỏ' => 'mining truck tires',
            '<p>Máy khoan thuỷ lực đập đỉnh hiệu Hyundai Everdigm model T400 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-102 mm, động cơ Diesel-Cummins bền bỉ, linh hoạt và đặc biệt chi phí vận hành, bảo dưỡng thấp. Phù hợp các ngành nghề: công trình xây dựng, khoan đá.</p><p><strong>' . $specs . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 400</td></tr><tr><td>Đường kính lỗ khoan</td><td>64-102 mm</td></tr><tr><td>Búa khoan</td><td>EHD 185</td></tr><tr><td>Máy nén khí</td><td>5,4 m3/phút</td></tr><tr><td>Động cơ</td><td>Cummins QSB6.7-173 HP</td></tr><tr><td>Trọng lượng</td><td>12.300 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-b.jpeg" /></p><p>' . $quote . '</p>' => '<p>Hyundai Everdigm T400 is a Korean top-hammer rock drill with a 64-102 mm hole diameter and a durable, flexible Cummins diesel engine with low running and maintenance costs. Suitable for construction and rock drilling.</p><p><strong>' . $specsEn . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 400</td></tr><tr><td>Hole diameter</td><td>64-102 mm</td></tr><tr><td>Drifter</td><td>EHD 185</td></tr><tr><td>Air compressor</td><td>5.4 m3/min</td></tr><tr><td>Engine</td><td>Cummins QSB6.7-173 HP</td></tr><tr><td>Weight</td><td>12,300 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-b.jpeg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan thủy lực đập đáy Hyundai Everdigm, được sản xuất tại Hàn Quốc, trang bị động cơ CAT (Mỹ) bền bỉ, đường kính lỗ khoan lên đến 178 mm. Búa khoan đập đáy do tập đoàn Hyundai Everdigm sản xuất. Ứng dụng cho các mỏ, khai trường rộng lớn, quy mô khai thác nhiều.</p><p><strong>' . $specs . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>D 700</td></tr><tr><td>Đường kính lỗ khoan</td><td>115-178 mm</td></tr><tr><td>Búa khoan</td><td>ERD 65</td></tr><tr><td>Máy nén khí</td><td>25 m3/phút - 25 bar</td></tr><tr><td>Động cơ</td><td>CAT C13</td></tr><tr><td>Trọng lượng</td><td>24.800 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/may-khoan-1.jpg" /></p><p>' . $quote . '</p>' => '<p>Hyundai Everdigm down-the-hole hydraulic drill, made in Korea, with a durable CAT (USA) engine and hole diameter up to 178 mm. The down-the-hole hammer is manufactured by Hyundai Everdigm. Used in large mines and high-volume quarries.</p><p><strong>' . $specsEn . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>D 700</td></tr><tr><td>Hole diameter</td><td>115-178 mm</td></tr><tr><td>Drifter</td><td>ERD 65</td></tr><tr><td>Air compressor</td><td>25 m3/min - 25 bar</td></tr><tr><td>Engine</td><td>CAT C13</td></tr><tr><td>Weight</td><td>24,800 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/may-khoan-1.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan thủy lực đập đỉnh hiệu Hyundai Everdigm model T500 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-127 mm, động cơ Diesel-Cummins bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp khai thác mỏ, công trình xây dựng, khoan đá.</p><p><strong>' . $specs . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 500</td></tr><tr><td>Đường kính lỗ khoan</td><td>64-122 mm</td></tr><tr><td>Búa khoan</td><td>EHD 230</td></tr><tr><td>Máy nén khí</td><td>11 m3/phút</td></tr><tr><td>Động cơ</td><td>Cummins 6CTAA8.2C-260HP</td></tr><tr><td>Trọng lượng</td><td>14.850 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-c.jpeg" /></p><p>' . $quote . '</p>' => '<p>Hyundai Everdigm T500 is a Korean top-hammer rock drill with a 64-127 mm hole diameter and a durable, flexible Cummins diesel engine with low running and maintenance costs. Suitable for mining, construction and rock drilling.</p><p><strong>' . $specsEn . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 500</td></tr><tr><td>Hole diameter</td><td>64-122 mm</td></tr><tr><td>Drifter</td><td>EHD 230</td></tr><tr><td>Air compressor</td><td>11 m3/min</td></tr><tr><td>Engine</td><td>Cummins 6CTAA8.2C-260HP</td></tr><tr><td>Weight</td><td>14,850 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-c.jpeg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan thủy lực đập đỉnh hiệu Hyundai Everdigm model T450 là máy khoan đá loại đập đỉnh (có búa khoan), xuất xứ: Hàn Quốc, có đường kính lỗ khoan 64-112 mm, động cơ Diesel-Cummins / CAT bền bỉ, linh hoạt và chi phí vận hành, bảo dưỡng thấp. Phù hợp khai thác mỏ, công trình xây dựng, khoan đá.</p><p><strong>' . $specs . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 450</td></tr><tr><td>Đường kính lỗ khoan</td><td>64-112 mm</td></tr><tr><td>Búa khoan</td><td>EHD 210</td></tr><tr><td>Máy nén khí</td><td>08 m3/phút</td></tr><tr><td>Động cơ</td><td>Cummins QSB6.7-173 HP / CAT 7.1-225HP</td></tr><tr><td>Trọng lượng</td><td>14.850 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-a.jpeg" /></p><p>' . $quote . '</p>' => '<p>Hyundai Everdigm T450 is a Korean top-hammer rock drill with a 64-112 mm hole diameter and a durable, flexible Cummins / CAT diesel engine with low running and maintenance costs. Suitable for mining, construction and rock drilling.</p><p><strong>' . $specsEn . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>T 450</td></tr><tr><td>Hole diameter</td><td>64-112 mm</td></tr><tr><td>Drifter</td><td>EHD 210</td></tr><tr><td>Air compressor</td><td>08 m3/min</td></tr><tr><td>Engine</td><td>Cummins QSB6.7-173 HP / CAT 7.1-225HP</td></tr><tr><td>Weight</td><td>14,850 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-a.jpeg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan thăm dò, lấy mẫu địa chất Hyundai Everdigm, được sản xuất tại Hàn Quốc, do tập đoàn Hyundai Everdigm sản xuất, có độ khoan sâu đến hơn 2.000 mét.</p><p><strong>' . $specs . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>ECR 18</td></tr><tr><td>Lực kéo</td><td>18 tấn</td></tr><tr><td>Đầu xoay</td><td>04 bậc, 02 bậc</td></tr><tr><td>Khoan sâu</td><td>2.250 mét</td></tr><tr><td>Động cơ</td><td>6CTAA8.3C-260 HP</td></tr><tr><td>Trọng lượng</td><td>9.000 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-02.jpeg" /></p><p>' . $quote . '</p>' => '<p>Hyundai Everdigm geological exploration and sampling drill, manufactured in Korea by Hyundai Everdigm, with drilling depth over 2,000 metres.</p><p><strong>' . $specsEn . '</strong></p><table border="1" cellpadding="6" cellspacing="0"><tbody><tr><td>Model</td><td>ECR 18</td></tr><tr><td>Pullback</td><td>18 tonnes</td></tr><tr><td>Rotary head</td><td>4-speed, 2-speed</td></tr><tr><td>Drilling depth</td><td>2,250 metres</td></tr><tr><td>Engine</td><td>6CTAA8.3C-260 HP</td></tr><tr><td>Weight</td><td>9,000 kg</td></tr></tbody></table><p><img alt="" src="/uploads/lienan/products/everdigm-02.jpeg" /></p><p>' . $quoteEn . '</p>',
            '<p>Phụ kiện khoan: Cần khoan-Mũi khoan-Chuôi búa được sản xuất và quản lý chất lượng theo tiêu chuẩn nhà sản xuất Hyundai Everdigm (Hàn Quốc).</p><p>Cần mũi khoan: T51-T45-T38.</p><p>Mũi khoan 89mm-102mm-115mm-127 mm.</p><p>Mũi khoan-búa khoan đập đáy.</p><p><img alt="Phụ kiện khoan Hyundai Everdigm" src="/uploads/lienan/products/phu-kien-IMG_5333.JPG" /></p><p>' . $quote . '</p>' => '<p>Drilling accessories: rods, bits and shank adapters manufactured and quality-controlled to Hyundai Everdigm (Korea) standards.</p><p>Drill rods: T51-T45-T38.</p><p>Bits 89mm-102mm-115mm-127 mm.</p><p>Down-the-hole bits and hammers.</p><p><img alt="Hyundai Everdigm drilling accessories" src="/uploads/lienan/products/phu-kien-IMG_5333.JPG" /></p><p>' . $quoteEn . '</p>',
            '<p>Phụ tùng chính hãng hiệu Volvo, nguồn gốc xuất xứ rõ ràng. Cam kết đúng chất lượng, xuất xứ.</p><p>Phụ tùng chính hãng hiệu Volvo cho các máy: xúc đào, xúc lật, xe ô tô tải ben (khung mềm).</p><p><img alt="Phụ tùng Volvo" src="/uploads/lienan/products/02-IMG_2502-1-.JPG" /></p><p><img alt="Phụ tùng Volvo" src="/uploads/lienan/products/02-IMG_2505.JPG" /></p><p><img alt="Phụ tùng Volvo" src="/uploads/lienan/products/02-IMG_2506.JPG" /></p><p><img alt="Phụ tùng Volvo" src="/uploads/lienan/products/02-IMG_2507.JPG" /></p><p>' . $quote . '</p>' => '<p>Genuine Volvo spare parts with clear origin. Committed to the right quality and origin.</p><p>Genuine Volvo parts for excavators, wheel loaders and articulated dump trucks.</p><p><img alt="Volvo spare parts" src="/uploads/lienan/products/02-IMG_2502-1-.JPG" /></p><p><img alt="Volvo spare parts" src="/uploads/lienan/products/02-IMG_2505.JPG" /></p><p><img alt="Volvo spare parts" src="/uploads/lienan/products/02-IMG_2506.JPG" /></p><p><img alt="Volvo spare parts" src="/uploads/lienan/products/02-IMG_2507.JPG" /></p><p>' . $quoteEn . '</p>',
            '<p>Phụ tùng chính hãng Epiroc, có nguồn gốc, xuất xứ rõ ràng.</p><p>Bơm chính. Phin lọc chính hãng Epiroc. Gầm-xích di chuyển máy khoan Epiroc.</p><p><img alt="Máy khoan Epiroc" src="/uploads/lienan/products/07-may-khoan-xoay-cau-2.jpg" /></p><p>' . $quote . '</p>' => '<p>Genuine Epiroc spare parts with clear origin.</p><p>Main pump. Genuine Epiroc filters. Undercarriage and tracks for Epiroc drilling rigs.</p><p><img alt="Epiroc drilling rig" src="/uploads/lienan/products/07-may-khoan-xoay-cau-2.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>Phụ tùng chính hãng Sandvik, được LIEN AN JSC nhập khẩu trực tiếp, có nguồn gốc, xuất xứ rõ ràng.</p><p><img alt="Phụ tùng máy khoan Sandvik" src="/uploads/lienan/products/08-may-khoan-sanvic-1.jpg" /></p><p>' . $quote . '</p>' => '<p>Genuine Sandvik spare parts imported directly by LIEN AN JSC, with clear origin.</p><p><img alt="Sandvik drilling spare parts" src="/uploads/lienan/products/08-may-khoan-sanvic-1.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan thủy lực đập đỉnh SOOSAN CMS (JUNJIN), dễ vận hành và bảo dưỡng. Búa khoan hoạt động năng suất và hiệu quả.</p><p>MÁY KHOAN THỦY LỰC JD-1300 &amp; JD-1400.</p><p>Xuất xứ: KOREA (Hàn Quốc). Búa khoan: YH135 / JET 11. Cần khoan: T45 / T51.</p><p>Động cơ: CUMMINS QSC8.3 (Mỹ)</p><p>Công suất động cơ: 260HP/2.200 vòng/phút (153kw)</p><p>Máy nén khí: AIRMAN-JAPAN (Nhật Bản)</p><p>Chiều dài cần khoan: 3660mm</p><p>Đường kính lỗ khoan: 102mm - 127mm</p><p>Độ sâu lỗ khoan lớn nhất: 25m</p><p>' . $quote . '</p>' => '<p>SOOSAN CMS (JUNJIN) top-hammer hydraulic drilling rig, easy to operate and maintain. The drill hammer works productively and efficiently.</p><p>HYDRAULIC DRILLING RIGS JD-1300 &amp; JD-1400.</p><p>Origin: KOREA. Drifter: YH135 / JET 11. Drill rods: T45 / T51.</p><p>Engine: CUMMINS QSC8.3 (USA)</p><p>Engine power: 260HP/2,200 rpm (153kW)</p><p>Air compressor: AIRMAN-JAPAN</p><p>Rod length: 3660mm</p><p>Hole diameter: 102mm - 127mm</p><p>Maximum hole depth: 25m</p><p>' . $quoteEn . '</p>',
            '<p>SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho các ngành may mặc, sản xuất dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ, với 03 dòng máy nén khí cơ bản là loại trục vít có dầu và không dầu và máy nén khí di động.</p><p>Máy nén khí trục vít di động (động cơ diesel và động cơ điện 03 pha).</p><p><img alt="Máy nén khí di động Sullair" src="/uploads/lienan/products/14-may-nen-khi-Sullair-1.jpg" /></p><p>' . $quote . '</p>' => '<p>SULLAIR is a US air-compressor manufacturer supplying air for garments, pharmaceuticals, food and beverage, construction and mining, with three main lines: oil-injected screw, oil-free screw and portable compressors.</p><p>Portable screw compressors (diesel and 3-phase electric).</p><p><img alt="Sullair portable air compressor" src="/uploads/lienan/products/14-may-nen-khi-Sullair-1.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>SULLAIR là nhà sản xuất máy nén khí đến từ Mỹ, chuyên cấp khí ứng dụng cho các ngành may mặc, sản xuất dược phẩm, thực phẩm đồ uống, xây dựng và khai thác mỏ.</p><p>Máy nén khí cố định trục vít: Series WS04-75 - WS18-75 24KT - Series LS20 &amp; 20S - Series LS90-110.</p><p><img alt="Máy nén khí công nghiệp Sullair" src="/uploads/lienan/products/15-may-nen-khi-Sullair-2.jpg" /></p><p>' . $quote . '</p>' => '<p>SULLAIR is a US air-compressor manufacturer supplying air for garments, pharmaceuticals, food and beverage, construction and mining.</p><p>Stationary screw compressors: Series WS04-75 - WS18-75 24KT - Series LS20 &amp; 20S - Series LS90-110.</p><p><img alt="Sullair industrial air compressor" src="/uploads/lienan/products/15-may-nen-khi-Sullair-2.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy nén khí di động Atlas Copco - máy nén khí chạy bằng động cơ diesel (hoặc động cơ điện) phục vụ cho ngành khai thác mỏ.</p><p><img alt="Máy nén khí di động Atlas Copco" src="/uploads/lienan/products/11-may-nen-khi-di-dong-alasco.jpg" /></p><p><img alt="Bảo dưỡng máy nén khí Atlas Copco" src="/uploads/lienan/products/atlas-IMG_1265D.JPG" /></p><p>' . $quote . '</p>' => '<p>Atlas Copco portable compressors - diesel (or electric) compressors for the mining industry.</p><p><img alt="Atlas Copco portable air compressor" src="/uploads/lienan/products/11-may-nen-khi-di-dong-alasco.jpg" /></p><p><img alt="Atlas Copco compressor maintenance" src="/uploads/lienan/products/atlas-IMG_1265D.JPG" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy nén khí hiệu Atlas Copco là nhà sản xuất hàng đầu về khí nén. Ứng dụng cho các ngành công nghiệp nặng, công nghiệp chế biến, khai thác mỏ.</p><p>Phụ tùng cho các dòng máy Atlas Copco:</p><ul><li>Máy nén khí trục vít.</li><li>Máy nén khí Piston.</li><li>Máy nén khí không dầu.</li></ul><p>Phụ tùng chính hãng Atlas Copco, xuất xứ EU, mới 100%.</p><p><img alt="Máy nén khí cố định Atlas Copco" src="/uploads/lienan/products/atlas-IMG_6125.JPG" /></p><p>' . $quote . '</p>' => '<p>Atlas Copco is a leading compressed-air manufacturer. Used in heavy industry, processing and mining.</p><p>Parts for Atlas Copco compressor lines:</p><ul><li>Screw compressors.</li><li>Piston compressors.</li><li>Oil-free compressors.</li></ul><p>Genuine Atlas Copco parts, EU origin, 100% new.</p><p><img alt="Atlas Copco stationary compressor" src="/uploads/lienan/products/atlas-IMG_6125.JPG" /></p><p>' . $quoteEn . '</p>',
            '<p>Máy khoan cầm tay khí nén BIG STONE KOREA.</p><p>LIEN AN JSC phân phối máy khoan cầm tay khí nén BIG STONE KOREA, gồm các model như BRD 322D, máy khoan cầm tay 6D, BRD16C, BRD24C.</p><p><img alt="Máy khoan cầm tay khí nén BIG STONE KOREA" src="/uploads/lienan/products/13-leg_drill_big-stone.jpg" /></p><p><img alt="Máy khoan cầm tay BRD 322D" src="/uploads/lienan/products/13-Leg_drill-322d.jpg" /></p><p>' . $quote . '</p>' => '<p>BIG STONE KOREA pneumatic handheld drills.</p><p>LIEN AN JSC distributes BIG STONE KOREA pneumatic handheld drills, including models such as BRD 322D, 6D handheld drill, BRD16C and BRD24C.</p><p><img alt="BIG STONE KOREA pneumatic handheld drills" src="/uploads/lienan/products/13-leg_drill_big-stone.jpg" /></p><p><img alt="BRD 322D handheld drill" src="/uploads/lienan/products/13-Leg_drill-322d.jpg" /></p><p>' . $quoteEn . '</p>',
            '<p>Công ty CP Thiết bị và Phụ tùng Liên An thăm và làm việc với hãng sản xuất máy khoan KOKEN BORING MACHINE CO., LTD tại Tokyo, Nhật Bản.</p>' => '<p>Lien An Equipment and Parts JSC visited and worked with drilling manufacturer KOKEN BORING MACHINE CO., LTD in Tokyo, Japan.</p>',
            '<p>Đoàn cán bộ Liên An thăm và làm việc với nhà sản xuất lốp Techking tại Thanh Đảo, Trung Quốc.</p>' => '<p>The Lien An team visited and worked with tire manufacturer Techking in Qingdao, China.</p>',
            '<p>LIEN AN JSC bàn giao 02 container lốp xe tải mỏ Techking ETRT9 14.00R25 cho dự án Hạ Long Xanh.</p>' => '<p>LIEN AN JSC handed over 2 containers of Techking ETRT9 14.00R25 mining truck tires for the Ha Long Xanh project.</p>',
            '<p>Vật tư chính hãng máy khoan thủy lực Junjin (Soosan) được Liên An nhập khẩu trực tiếp và phân phối tại Việt Nam.</p>' => '<p>Genuine Junjin (Soosan) hydraulic drilling supplies are imported directly and distributed in Vietnam by Lien An.</p>',
        ];
    }

    private function plainCmsValue($value)
    {
        $raw = (string) $value;
        $decoded = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded) || !isset($decoded[0]['lang_code'])) {
            return $raw;
        }
        foreach ($decoded as $entry) {
            if (is_array($entry) && ($entry['lang_code'] ?? '') === 'vi') {
                return (string) ($entry['content'] ?? '');
            }
        }
        return (string) ($decoded[0]['content'] ?? '');
    }
}
