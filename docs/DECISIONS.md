# Decisions

## Meaning

Settled choices for Maximum Signature Lines that someone could otherwise undo by accident, with the reasons that are
actually recorded. The source for the entries dated 2026-12-09 is the repository history and that day's maintenance
pass.

## Rebuilt for phpBB 3.3 as a standalone extension

**Date:** 2026-12-09 · **Status:** Current

The 3.3 version was written afresh and does not depend on `wolfsblvt/core` or any other extension.

**Why.** The earlier code supported phpBB 3.1 only. No further reason is recorded.

## No upgrade path from the 3.1 version

**Date:** 2026-12-09 · **Status:** Current

A board with the 3.1 version disables it and deletes its data before installing this one.

**Why.** The rebuild replaced the code and the migration, and upgrading in place was never tested.

## GPL-2.0-only

**Date:** 2026-12-09 · **Status:** Current

The extension is licensed GPL-2.0-only.

**Why.** phpBB is.

## Repository name `phpbb-ext-maximumsignaturelines`

**Date:** 2026-12-09 · **Status:** Current

The repository carries the `phpbb-ext-` prefix. The extension name stays `wolfsblvt/maximumsignaturelines`, so the
install folder differs from the repository name and the install instructions must name it.

**Why.** The prefix is the naming scheme for Wolfsblvt's phpBB extension repositories.
