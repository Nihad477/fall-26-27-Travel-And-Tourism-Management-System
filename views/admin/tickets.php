<?php
/* views/admin/tickets.php  -  Support Tickets (the Leader)
   The tiles and the ticket cards come from js/tickets.js (api/tickets.php). */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelTickets">
                <div class="tiles">
                    <div class="tile"><b id="tOpen">0</b><span>Open</span></div>
                    <div class="tile"><b id="tProgress">0</b><span>In progress</span></div>
                    <div class="tile"><b id="tResolved">0</b><span>Resolved</span></div>
                    <div class="tile"><b id="tHigh">0</b><span>High priority open</span></div>
                </div>

                <div class="box">
                    <div class="toolbar">
                        <label for="ticketSearch" class="hidden">Search</label>
                        <input type="text" id="ticketSearch" placeholder="Search subject or user">
                        <label for="ticketStatus" class="hidden">Status</label>
                        <select id="ticketStatus">
                            <option value="">Any status</option>
                            <option>Open</option>
                            <option>In Progress</option>
                            <option>Resolved</option>
                        </select>
                        <label for="ticketPriority" class="hidden">Priority</label>
                        <select id="ticketPriority">
                            <option value="">Any priority</option>
                            <option>High</option>
                            <option>Medium</option>
                            <option>Low</option>
                        </select>
                    </div>
                    <div id="ticketList"><p class="muted">Loading tickets...</p></div>
                    <!-- The status changes (JSON) and the Remove buttons send this token (CSRF) -->
                    <input type="hidden" id="csrfToken" value="<?= csrfToken() ?>">
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
