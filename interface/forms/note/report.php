<?php

/*
 * Work/School Note Form report.php
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    Nikolai Vitsyn
 * @author    Brady Miller <brady.g.miller@gmail.com>
 * @copyright Copyright (c) 2004-2005 Nikolai Vitsyn
 * @copyright Copyright (c) 2019 Brady Miller <brady.g.miller@gmail.com>
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */



use OpenEMR\BC\Utilities;
use OpenEMR\Core\OEGlobalsBag;

require_once(__DIR__ . '/../../globals.php');
require_once(OEGlobalsBag::getInstance()->get("srcdir") . "/api.inc.php");

function note_report($pid, $encounter, $cols, $id): void
{
    $count = 0;
    $data = formFetch("form_note", $id);
    if ($data) {
        print "<table><tr>";
        foreach ($data as $key => $value) {
            if (
                in_array($key, ["id", "pid", "user", "groupname", "authorized", "activity", "date"]) ||
                Utilities::isDateEmpty($value)
            ) {
                continue;
            }

            if ($value == "on") {
                $value = "yes";
            }

            $key = ucwords(str_replace("_", " ", $key));
            $valueText = is_string($value) ? $value : '';
            print("<tr>\n");
            print("<tr>\n");
            // Note labels are dynamic; translate unconditionally via xl().
            // @phpstan-ignore argument.type (note labels are dynamic content)
            $keyLabel = xl($key);
            if ($key == "Note Type") {
                // @phpstan-ignore argument.type (note values are dynamic content)
                $valueLabel = xl($valueText);
                print "<td><span class=bold>" . text($keyLabel) . ": </span><span class=text>" . text($valueLabel) . "</span></td>";
            } elseif ($key == "Date Of Signature") {
                print "<td><span class=bold>" . text($keyLabel) . ": </span><span class=text>" . oeFormatShortDate($value) . "</span></td>";
            } else {
                print "<td><span class=bold>" . text($keyLabel) . ": </span><span class=text>" . text($value) . "</span></td>";
            }

            $count++;
            if ($count == $cols) {
                $count = 0;
                print "</tr><tr>\n";
            }
        }
    }

    print "</tr></table>";
}
