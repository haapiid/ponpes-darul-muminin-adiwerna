<?php

function format_hari_pelaksanaan($hari)
{
     if (empty($hari))
          return 'Setiap Hari';

     $days = explode(',', $hari);
     $formatted = array_map('ucfirst', $days);
     return implode('-', $formatted);
}