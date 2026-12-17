<?php

function debug_log(string $message)
{
    return error_log(sprintf("\033[41m%s\033[0m", $message));
}
