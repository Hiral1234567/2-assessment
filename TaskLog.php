<?php
class TaskLog {
    public $task;
    public $duration;
    public $date;

    public function __construct($task, $duration) {
        $this->task = $task;
        $this->duration = $duration;
        $this->date = date("Y-m-d");
    }
}
?>
