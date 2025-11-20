<?php
function getPersonsForCards($personsArr, $design_options)
{
    $persons_result = null;

    if (!empty($personsArr) && is_array($personsArr)) {
        $show_position    = !empty($design_options['show_position']);
        $position_wrapped = !empty($design_options['wrap_position']);
        $show_commas      = !empty($design_options['show_commas']);

        $persons_output = [];

        foreach ($personsArr as $person) {
            $name = '<span class="events_itm_persons__name">' . htmlspecialchars($person['name']) . '</span>';

            $position = '';
            if ($show_position && !empty($person['position'])) {
                $pos_text = htmlspecialchars($person['position']);
                $position = $position_wrapped ? " ({$pos_text})" : " {$pos_text}";
            }

            $persons_output[] = '<span class="events_itm_persons__person">' . $name . $position . '</span>';
        }

        if (!empty($persons_output)) {
            $separator = $show_commas ? ', ' : ' ';
            $persons_result = implode($separator, $persons_output);
        }
    }

    return $persons_result;
}
