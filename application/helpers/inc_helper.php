<?php

if (!function_exists('inc_truncate_words')) {
    function inc_truncate_words($string, $word_limit = 10, $suffix = '...')
    {
        // Remove <img> and <iframe> tags
        $string = preg_replace('/<img[^>]*>|<iframe[^>]*>.*?<\/iframe>/i', '', $string);

        // Optionally, strip other HTML tags (if you want to remove all HTML tags, you can uncomment the line below)
        // $string = strip_tags($string);

        // Split the string into an array of words
        $words = explode(' ', $string);

        // Check if the number of words exceeds the limit
        if (count($words) > $word_limit) {
            // Truncate the array and add the suffix
            return implode(' ', array_slice($words, 0, $word_limit)) . $suffix;
        } else {
            // If the word count is within the limit, return the string as is
            return $string;
        }
    }
}

if (!function_exists('inc_get_table_count')) {
    function inc_get_table_count($table)
    {
        // Load the CodeIgniter instance
        $CI = &get_instance();

        // Check if the table exists in the database
        if ($CI->db->table_exists($table)) {
            // Query to get the row count of the table
            $CI->db->from($table);
            return $CI->db->count_all_results();
        } else {
            // Return false if the table doesn't exist
            return false;
        }
    }
}

if (!function_exists('inc_format_date')) {
    function inc_format_date($timestamp)
    {

        if (isset($GLOBALS['settings']['inc_date_format'])) {
            $format = $GLOBALS['settings']['inc_date_format'];
            return date($format, $timestamp);
        } else {
            return date('m/d/Y', $timestamp);
        }
    }
}

if (!function_exists('inc_format_time')) {
    function inc_format_time($timestamp)
    {

        if (isset($GLOBALS['settings']['inc_time_format'])) {
            $format = $GLOBALS['settings']['inc_time_format'];
            return date($format, $timestamp);
        } else {
            return date('H:i', $timestamp);
        }
    }
}





if (!function_exists('generateAltTextFromUrl')) {
    function generateAltTextFromUrl($url, $cardName)
    {
        $parsedUrl = parse_url($url);


        if (!isset($parsedUrl['path']) || $parsedUrl['path'] === '/') {
            return $cardName;
        }


        $lastPart = basename($parsedUrl['path']);


        if (empty($lastPart)) {
            return $cardName;
        }
        // Decode URL-encoded characters
        $lastPart = urldecode($lastPart);


        // Replace hyphens, underscores, and percentage signs with spaces
        $altText = str_replace(['-', '_', '%'], ' ', $lastPart);


        return $altText;
    }
}

if (!function_exists('imgWithScale')) {
    function imgWithScale($imgUrl)
    {
        return '<a href="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" class="inc__info-sidenav-img" data-fancybox="">
                <img src="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" loading="lazy">
            </a>';
    }
}

if (!function_exists('learnMoreInfo')) {

    function learnMoreInfo($linksArr)
    {
        // Ensure all items are strings and escape them if needed
        $linksHtml = implode(' ', $linksArr);

        return '
        <h5>Learn More</h5>
        <div class="inc__learn-more-btns">
            ' . $linksHtml . '
        </div>
    ';
    }
}

if (!function_exists('create_thumb')) {
    function create_thumb($source_path, $thumb_path, $max_width = 300, $max_height = 200)
    {
        $source_path = urldecode($source_path);
        if (!file_exists($source_path)) return false;

        $filename = basename($source_path);

        // Load source image
        $info = getimagesize($source_path);
        $mime = $info['mime'];

        switch ($mime) {
            case 'image/jpeg':
                $img = imagecreatefromjpeg($source_path);
                break;
            case 'image/png':
                $img = imagecreatefrompng($source_path);
                break;
            case 'image/gif':
                $img = imagecreatefromgif($source_path);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $img = imagecreatefromwebp($source_path);
                } else {
                    return false; // WebP not supported
                }
                break;
            default:
                return false;
        }

        $src_w = imagesx($img);
        $src_h = imagesy($img);

        $ratio = min($max_width / $src_w, $max_height / $src_h);
        $new_w = intval($src_w * $ratio);
        $new_h = intval($src_h * $ratio);

        $thumb = imagecreatetruecolor($new_w, $new_h);

        // Fill background with white for non-square images
        $white = imagecolorallocate($thumb, 255, 255, 255);
        imagefill($thumb, 0, 0, $white);

        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $new_w, $new_h, $src_w, $src_h);

        // Ensure directory exists
        $thumb_dir = dirname($thumb_path);
        if (!is_dir($thumb_dir)) {
            mkdir($thumb_dir, 0755, true);
        }

        imagejpeg($thumb, $thumb_path, 85);

        imagedestroy($img);
        imagedestroy($thumb);

        return true;
    }

    if (!function_exists('slugify')) {
        function slugify($text)
        {
            // Replace non-letter or digits by -
            $text = preg_replace('~[^\pL\d]+~u', '-', $text);

            // Transliterate (convert accented characters)
            $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

            // Remove unwanted characters
            $text = preg_replace('~[^-\w]+~', '', $text);

            // Trim
            $text = trim($text, '-');

            // Remove duplicate -
            $text = preg_replace('~-+~', '-', $text);

            // Lowercase
            $text = strtolower($text);

            // Return 'n-a' if string is empty
            return !empty($text) ? $text : 'n-a';
        }
    }

    if (!function_exists('get_thumb_url')) {
        function get_thumb_url($img)
        {
            $thumb_url = '';
            if (!empty($img)) {
                $path = $img;

                $folder   = dirname($path); // "/uploads/images/temp"
                $filename = basename(urldecode($path)); // get real file name
                $thumb_url = $folder . '/thumb/' . rawurlencode($filename); // re-encode for URL
            }

            $thumb_url = !empty($thumb_url) ? $thumb_url : $img;
            return htmlspecialchars($thumb_url);
        }
    }
}

if (!function_exists('format_single_date')) {
    /**
     * Format a single UNIX timestamp into a human-readable date.
     *
     * @param mixed $timestamp UNIX timestamp or numeric string
     * @param string $format PHP date format
     * @return string
     */


    function format_single_date($timestamp, $format = null)
    {
        if ($format === null && isset($GLOBALS['settings']['inc_date_format'])) {
            $format = $GLOBALS['settings']['inc_date_format'];
        }

        // Fallback default
        if ($format === null) {
            $format = 'd.m.Y';
        }

        if (!empty($timestamp) && is_numeric($timestamp)) {

            return date($format, (int) $timestamp);
        }

        return '';
    }
}

if (!function_exists('format_single_time')) {
    /**
     * Format a time string (e.g. "15:30" or "3:30 PM") to a consistent format.
     *
     * @param string $timeStr
     * @param string|null $format PHP time format (e.g. 'H:i', 'h:i A')
     * @return string
     */
    function format_single_time($timeStr, $format = null)
    {
        // Use global setting if format is not provided
        if ($format === null && isset($GLOBALS['settings']['inc_time_format'])) {
            $format = $GLOBALS['settings']['inc_time_format'];
        }

        // Fallback default format
        if ($format === null) {
            $format = 'H:i';
        }

        if (!empty($timeStr)) {
            $timestamp = strtotime($timeStr);
            if ($timestamp !== false) {
                return date($format, $timestamp);
            }
        }

        return '';
    }
}

if (!function_exists('get_country_name_by_id')) {
    function get_country_name_by_id($country_id, $lang_id = null)
    {
        if (!$country_id || !is_numeric($country_id)) {
            return null;
        }

        $lang_id = $lang_id ?? @$GLOBALS['current_lang']['id'];

        $join_array = [
            [
                'table' => 'countries_texts',
                'condition' => 'countries.id = countries_texts.id AND countries_texts.langs_id = ' . intval($lang_id),
                'type' => 'inner'
            ]
        ];

        $CI = &get_instance();
        $result = $CI->autoload_model->get_item_lang('countries', $country_id, $lang_id, $join_array);

        return @$result['name'] ?? null;
    }


    if (!function_exists('enrich_events')) {
        function enrich_events($controller, &$events, $events_labels)
        {
            if (!correct_array($events)) {
                return;
            }

            $persons_ids = [0 => 0];
            foreach ($events as $event) {
                $content = json_decode($event['content'], true);
                if (correct_array($content)) {
                    foreach ($content as $block) {
                        if (correct_array(@$block['persons'])) {
                            foreach ($block['persons'] as $pid) {
                                $persons_ids[$pid] = $pid;
                            }
                        }
                    }
                }
            }

            $cond_array = ['status' => 1, 'id' => $persons_ids];
            $persons = $controller->autoload_model->reverse_array(
                $controller->autoload_model->get_items_lang(@$GLOBALS['current_lang']['id'], 'persons', $cond_array, false, [['field' => 'sort_order', 'type' => 'ASC']])
            );

            $persons_item_page = $controller->autoload_model->get_items_lang(
                @$GLOBALS['current_lang']['id'],
                'menus_items',
                ['status' => 1, 'controllers_id' => 11]
            );
            if ($persons_item_page) {
                $persons_page_alias = @$persons_item_page[0]['alias'];
            } else {
                $persons_page_alias = '';
            }

            foreach ($events as &$event) {
                $event['content'] = json_decode($event['content'], true);
                $persons_time = [];

                if (correct_array($event['content'])) {
                    foreach ($event['content'] as $block) {
                        if (correct_array(@$block['persons'])) {
                            foreach ($block['persons'] as $person_id) {
                                if (!empty($persons[$person_id])) {
                                    $person = $persons[$person_id];
                                    $url = !empty($person['link']) ? $person['link'] : $person['alias'];

                                    $persons_time[] = [
                                        'name'     => $person['name'],
                                        'position' => $person['position'],
                                        'url'      => $url,
                                    ];
                                }
                            }
                        }
                    }
                }

                $event['persons'] = $persons_time;

                // Location
                $location = null;
                if (!empty($event['locations_id'])) {
                    $location = $controller->autoload_model->get_item('events_locations', $event['locations_id'], 1);
                }

                if ($location) {
                    $fields = ['location', 'countries_id', 'name'];
                    foreach ($fields as $f) {
                        if (empty($event[$f]) && !empty($location[$f])) {
                            $event[$f] = $location[$f];
                        }
                    }

                    $event['location_name'] = !empty($event['custom_location_name']) ? $event['custom_location_name'] : $location['name'];
                } else {
                    $event['location_name'] = $event['custom_location_name'];
                }

                if (!empty($event['countries_id'])) {
                    $event['location_country'] = get_country_name_by_id($event['countries_id']);
                }

                // Event label info
                if (!empty($event['events_labels_id']) && isset($events_labels[$event['events_labels_id']])) {
                    $event['events_labels_info'] = $events_labels[$event['events_labels_id']];
                } else {
                    $event['events_labels_info'] = null;
                }

                $event['link'] = @$GLOBALS['lang_alias'] . 'events/' . $event['id'] . '-' . $event['alias'];
            }
        }
    }
}




if (!function_exists('generateBlockName')) {
    function generateBlockName(array $block): string
    {
        $type  = strtolower((string)($block['type'] ?? ''));
        $limit = isset($block['snippet_limit']) && (int)$block['snippet_limit'] > 0
            ? (int)$block['snippet_limit']
            : 100;

        // --- small helpers ---------------------------------------------------
        $decode = static function (string $s): string {
            return html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        };
        $makeSnippet = static function (string $html, int $limit) use ($decode): string {
            $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($decode($html))));
            if ($plain === '') return '';
            return (mb_strlen($plain, 'UTF-8') > $limit)
                ? rtrim(mb_substr($plain, 0, $limit, 'UTF-8')) . '…'
                : $plain;
        };
        $iframeTitleOrSrc = static function (string $html): string {
            if ($html !== '' && preg_match('/<iframe[^>]*\btitle=[\'"]([^\'"]+)[\'"][^>]*>/i', $html, $m)) {
                return trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
            if ($html !== '' && preg_match('/<iframe[^>]*\bsrc=[\'"]([^\'"]+)[\'"][^>]*>/i', $html, $m)) {
                $src  = $m[1];
                $path = parse_url($src, PHP_URL_PATH) ?: '';
                $nameFromPath = $path !== '' ? trim(urldecode(basename($path))) : '';
                $qs = [];
                parse_str(parse_url($src, PHP_URL_QUERY) ?: '', $qs);
                $ytId = $qs['v'] ?? $nameFromPath;
                return $ytId !== '' ? $ytId : preg_replace('~^https?://(www\.)?~i', '', $src);
            }
            return '';
        };
        $firstImageSrc = static function (array $block, string $html = ''): string {
            if (!empty($block['images']) && is_array($block['images'])) {
                foreach ($block['images'] as $img) {
                    if (is_string($img) && $img !== '') return trim($img);
                }
            }
            if (!empty($block['image']) && is_string($block['image'])) {
                return trim($block['image']);
            }
            if ($html !== '' && preg_match('/<img[^>]*\bsrc=[\'"]([^\'"]+)[\'"][^>]*>/i', $html, $m)) {
                return trim($m[1]);
            }
            return '';
        };
        // ---------------------------------------------------------------------

        // IMAGES → first image src
        if ($type === 'images') {
            $img = $firstImageSrc($block, (string)($block['text'] ?? ''));
            return $img !== '' ? $img : 'Untitled';
        }

        // CHESS / TEXT → embed title/src OR text snippet OR first image
        if ($type === 'chess' || $type === 'text') {
            $html = (string)($block['text'] ?? '');
            $embed = $iframeTitleOrSrc($html);
            if ($embed !== '') return $embed;

            $snippet = $makeSnippet($html, $limit);
            if ($snippet !== '') return $snippet;

            $img = $firstImageSrc($block, $html);
            if ($img !== '') return $img;

            return $type === 'chess' ? 'Untitled' : 'Text';
        }

        // EVENT → composition name OR title OR text snippet
        if ($type === 'event') {
            $cid = (int)($block['compositions_id'] ?? 0);
            if ($cid > 0) {
                static $compNameCache = [];
                if (!isset($compNameCache[$cid])) {
                    $ci = get_instance();
                    if (empty($ci->db)) $ci->load->database();
                    $langId = (int)($GLOBALS['default_lang']['id'] ?? 1);
                    $row = $ci->db->select('name')
                        ->from('compositions_texts')
                        ->where('id', $cid)
                        ->where('langs_id', $langId)
                        ->get()->row_array();
                    $compNameCache[$cid] = trim($row['name'] ?? '');
                }
                if ($compNameCache[$cid] !== '') {
                    return 'Composition: ' . $compNameCache[$cid];
                }
            }
            $title = trim((string)($block['title'] ?? ''));
            if ($title !== '') return $title;

            $html = (string)($block['text'] ?? '');
            $snippet = $makeSnippet($html, $limit);
            if ($snippet !== '') return $snippet;

            return 'Event';
        }

        // NEWESTS → "Title (area)" or just Title or just area
        if ($type === 'newests') {
            $title = trim((string)($block['title'] ?? ''));
            $area  = trim((string)($block['area'] ?? ''));
            if ($title !== '' && $area !== '') return $title . ' (' . $area . ')';
            if ($title !== '') return $title;
            if ($area !== '')  return ucfirst($area);
            return 'New items';
        }

        // CARDS → block title, else first card name
        if ($type === 'cards') {
            $title = trim((string)($block['title'] ?? ''));
            if ($title !== '') return $title;

            if (!empty($block['items']) && is_array($block['items'])) {
                // items may be keyed [1=>[name=>...], 2=>...]
                foreach ($block['items'] as $it) {
                    $name = trim((string)($it['name'] ?? ''));
                    if ($name !== '') return $name;
                }
            }
            return 'Cards';
        }

        // Other types will be handled later
        return '';
    }
}
