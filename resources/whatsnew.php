<?php

/*
 * Short, plain-English release notes shown in the "A new version of Desk is available" banner.
 * Newest release LAST, ids ascending. Add an entry with every deploy that people would notice.
 * A browser on an older version is shown every release newer than the one it loaded with (max 3).
 */
return [
    [
        'id' => 1, 'date' => '2026-10-02',
        'items' => [
            'Chat and task comments now arrive instantly.',
            'Browser notifications when Desk is closed (turn them on in Profile > Notifications).',
            'Messages up to 15,000 characters; file names are kept on download.',
        ],
    ],
    [
        'id' => 2, 'date' => '2026-10-03',
        'items' => [
            'New: voice calls from any one-to-one chat (phone icon in the chat header). The call opens in its own small window, so you can keep browsing.',
            'Voice notes: click the waveform to jump, choose 1x / 1.5x / 2x speed, and see a live level while recording.',
        ],
    ],
    [
        'id' => 3, 'date' => '2026-10-05',
        'items' => [
            'Faster everywhere: pages open noticeably quicker.',
            'The Kanban board no longer redraws everything each time someone edits a task.',
            'Fixed: Forward message did nothing. Fixed: voice calls failing to connect across networks.',
        ],
    ],
    [
        'id' => 4, 'date' => '2026-10-05',
        'items' => [
            'New: this notice. When Desk is updated, open tabs now tell you and list what changed, so a reload picks up the fixes.',
        ],
    ],
    [
        'id' => 5, 'date' => '2026-10-05',
        'items' => [
            'Behind the scenes: Desk now records how smoothly pages run on each computer (no content, just timings), to track down lag.',
        ],
    ],
    [
        'id' => 6, 'date' => '2026-10-05',
        'items' => [
            'Smoother on slower computers: the animated background no longer loops endlessly, and Desk can switch to a lighter look by itself (Profile > Notifications > Performance mode).',
        ],
    ],
    [
        'id' => 7, 'date' => '2026-10-05',
        'items' => [
            'Images are shown in their full original quality (the small-preview change was reverted).',
        ],
    ],
    [
        'id' => 8, 'date' => '2026-10-05',
        'items' => [
            'Chats, the chat list and tasks you opened before now appear instantly when you open them again; attachments and images are kept by the browser instead of being downloaded every time.',
        ],
    ],
    [
        'id' => 9, 'date' => '2026-10-05',
        'items' => [
            'Fixed: voice notes sent from the chat panel (the side chat) were not being sent.',
        ],
    ],
    [
        'id' => 10, 'date' => '2026-10-05',
        'items' => [
            "Task attachments: clicking an image now opens a viewer with next / previous arrows for the task's other images.",
        ],
    ],
    [
        'id' => 11, 'date' => '2026-10-06',
        'items' => [
            'Fixed: .sql, .zip etc. now download on click.',
        ],
    ],
    [
        'id' => 12, 'date' => '2026-10-07',
        'items' => [
            'Fixed: "Download all" back in task files.',
            'New: delete and edit task comments, even with attachments.',
        ],
    ],
    [
        'id' => 13, 'date' => '2026-10-07',
        'items' => [
            'Responsible no longer becomes a participant; old responsible stays as observer.',
        ],
    ],
    [
        'id' => 14, 'date' => '2026-10-07',
        'items' => [
            'Fixed: kanban card avatar updates when responsible changes.',
        ],
    ],
    [
        'id' => 15, 'date' => '2026-10-08',
        'items' => [
            'New: observers can remove themselves.',
        ],
    ],
    [
        'id' => 16, 'date' => '2026-10-09',
        'items' => [
            'Fixed: many attachments collapse into a +N tile.',
            'Fixed: bell "9+" badge alignment.',
        ],
    ],
    [
        'id' => 17, 'date' => '2026-10-09',
        'items' => [
            'New: task description is an editor; pictures go where your cursor is.',
        ],
    ],
    [
        'id' => 18, 'date' => '2026-10-09',
        'items' => [
            'New: Payment Terminal tab (by permission).',
        ],
    ],
    [
        'id' => 19, 'date' => '2026-10-14',
        'items' => [
            'Fixed: SVG attachments show.',
            'Fixed: pasting keeps bold, links and lists.',
        ],
    ],
    [
        'id' => 20, 'date' => '2026-10-14',
        'items' => [
            'Update notice now lists what changed.',
        ],
    ],
    [
        'id' => 21, 'date' => '2026-10-14',
        'items' => [
            'Fixed: a task sometimes would not open (stuck after a bad reply).',
        ],
    ],
    [
        'id' => 22, 'date' => '2026-10-15',
        'items' => [
            'Fixed: a photo showed twice while it was being sent.',
        ],
    ],
    [
        'id' => 23, 'date' => '2026-10-15',
        'items' => [
            'Laptop screens (1025-1535px): same desktop layout, everything just a bit smaller.',
        ],
    ],
    [
        'id' => 24, 'date' => '2026-10-16',
        'items' => [
            'New: the IKIA Desk phone app. Tasks and chats stay in sync with this computer. Tap "Download app" in the sidebar.',
        ],
    ],
    [
        'id' => 25, 'date' => '2026-10-22',
        'items' => [
            'Fixed: dropping several pictures into a new task now keeps all of them.',
        ],
    ],
    [
        'id' => 26, 'date' => '2026-10-29',
        'items' => [
            'Fixed: chat jumped back to the newest message while you were scrolling up. Also only one "scroll to newest" arrow shows now.',
        ],
    ],
    [
        'id' => 27, 'date' => '2026-12-09',
        'items' => [
            'New: hand a task over to someone else. Click the Task owner in a task to pick the new owner; you stay on it as an observer.',
            'Faster pages: the team list and task panel load lighter.',
        ],
    ],
    [
        'id' => 28, 'date' => '2026-12-09',
        'items' => [
            'Fixed: the deadline calendar in a new task no longer closes on every click or gets cut off. Pick the date and time, it updates as you go, and it closes when you click outside.',
        ],
    ],
    [
        'id' => 29, 'date' => '2026-12-09',
        'items' => [
            'Fixed: taking a picture out of a task description box (the x on it) now only removes it from the box. It stays in the Files of the task.',
            'New: files and videos you send in chats and task comments show a progress bar while they upload, then "Sending…" until they are delivered. You can cancel an upload with the x.',
        ],
    ],
    [
        'id' => 30, 'date' => '2026-12-09',
        'items' => [
            'New: a file or video you are uploading in a chat or task comment keeps uploading if you reload the page. When it is done it appears in the same box, ready to send. The x on it stops it for good.',
            'Fixed: the word "Description" no longer overlaps "Uploading…" while a picture uploads into a new task.',
        ],
    ],
    [
        'id' => 31, 'date' => '2026-12-21',
        'items' => [
            'New: group chats now have a Members list (open it with the panel icon at the top of the chat). The person who made the group, and admins, can add people and remove them. Anyone can leave a group.',
            'Fixed: when making a new group the whole list of people now scrolls properly, and there is a search box to find someone.',
        ],
    ],
    [
        'id' => 32, 'date' => '2026-12-21',
        'items' => [
            'New: the person who made a group, and admins, can change the group name (pen icon in the Members panel) or delete the whole group.',
        ],
    ],
    [
        'id' => 33, 'date' => '2026-12-21',
        'items' => [
            'New: you can make someone an admin of a group (shield icon next to their name in the Members panel). A group admin can add and remove people, rename and delete that group.',
        ],
    ],
];
