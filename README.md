moodle-block_profileselectorhtml
================================

This very simple block allows some content to be distributed against rules over the profile values.

Any amount of rules can be added, each projecting a specific content to the users in the block content.

Each rule can check 2 profile values and compute and operated result.

People matching several rules will see each matching content in order.

There is a specific content "for match none", and a last content can be shown to all (matching or non matching).

This allows providing specific information to be published to some class of users, independantly 
of their local role or status in the course.

Versions
========

MOODLE_24_STABLE Moodle 2.4 specific additions

master : on progress developement

2025011400 (X.X.0001) : Coding style: the PSR12 operator spacing rules are now disabled at the top of the PHP files, as string concatenations are
written without spaces. No functional change.
Coding style: the header docblock of the PHP files is now followed by a single blank line.
Coding style: useless MOODLE_INTERNAL checks are removed from the PHP files that only declare a class.

2025011400 (X.X.0002) : Security: the block configuration is now decoded with unserialize_object(), so that no other class than stdClass can be
instantiated from the stored data.

2025011400 (X.X.0003) : Coding style: phpcs and phpmd fixes (docblocks, short arrays, language strings order, unused
variables...). No functional change.

2025011400 (X.X.0004) : Coding style: multi-line calls, class braces, control structures and switch cases now follow the
PSR12 rules. No functional change.
