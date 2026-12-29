---
name: pr-review-merge-prep
description: The rules of Symfony UX for reviewing a pull request and making it merge-ready, on top of the generic pr-review skill. Use when reviewing PRs (one or a batch), verifying a submitted fix, retargeting a PR to another branch, or amending a contributor's work before merge.
---

# PR review and merge preparation

Read `.agents/skills/pr-review/SKILL.md` first. It contains the method, such as how to verify a fix, challenge new API, probe the resource use, triage CI, run a batch and rework a branch. This skill adds the rules of this repository, and these rules win when the two disagree.

`pr-review` and `public-api` are copies from https://github.com/symfony/skills, so do not edit them here. Change a rule that applies to any project there, then update the copies with `npx skills update -p -y`. A rule about this repository goes in this file.

## Reviewing

- The public API of a package includes its Twig functions and its Stimulus values. The API challenge of `pr-review` applies to them too.
- Check the branch target. Bugfixes, features and deprecations go to 3.x. 2.x only receives security fixes and public security hardening, which target the lowest affected maintained branch. Both follow the `security-triage` skill of https://github.com/symfony/skills. Retarget a pull request opened against 2.x for anything else.
- A config tree must not depend on anything external. Reject a bundle `Configuration` class or `configure()` method that reads container parameters (`kernel.debug`), env vars, another extension's raw config or machine state (`extension_loaded()`, `class_exists()`) into node defaults, normalization or validation: the same tree must come out whatever the environment or the machine, because `config:dump-reference` and the generated config reference are built from it. Such a default belongs in the extension, behind a `defaultNull()` node whose `info()` names the fallback, or behind a static `'%kernel.debug%'` default that the extension resolves.
- Generated files must be reproducible. The same sources at the same path must give the same bytes, whatever the machine, the clock or what else the process did before. This covers the dumped container and its service ids, the output of cache warmers (the Css stylesheet, the Translator dump, the Icons cache, the LiveComponent template map), compiled templates and `.meta` files. Reject a change that puts any of the following into them, or into a hash used as an id or a file name: the current time, random bytes, `spl_object_id()`, a static counter, a file mtime or inode, or an order that comes from the filesystem (a `Finder` without a sort, `RecursiveDirectoryIterator`, `glob()` with `GLOB_NOSORT`). Take the build time from the `container.build_time` parameter, never from the clock. Keep absolute paths out of hashed ids, and make generated paths relative to the project or build directory where the generated code allows it, as the container dumper does. When a freshness check needs filesystem state, keep that state out of what is written without debug, and out of what is written when `SOURCE_DATE_EPOCH` is set. To settle a doubt, build the same app twice, once from a copy at another path, and diff the two `var/cache/prod` directories.
- A service that changes its own properties while handling a request must be reset before the next request, usually with the `kernel.reset` tag. Check when the reset runs: it must not happen in the middle of a request. Look for other services with the same flaw.
- The version constraints of the JavaScript packages are in `assets/package.json`, under `peerDependencies`. Check them like the ones of `composer.json`.
- Check documentation duties in both directions. A feature needs its `CHANGELOG.md` entry and its documentation in `src/<Package>/doc/*.rst`, in the same PR; a deprecation also needs its upgrade note. A plain bugfix carries no CHANGELOG entry: the CHANGELOG lists features, deprecations, backward-compatibility breaks and bugs big enough that someone upgrading needs to know. The Toolkit is the exception: a bugfix to a recipe gets an entry too. Check that an entry sits under the topmost, unreleased version heading of the package's `CHANGELOG.md`. Contributors routinely file it under a version that already shipped, because that was the branch they opened against.
- A bug in JS behavior needs a test that runs the real Stimulus controller. This can mean a Playwright test.

## Batch review

- Put each worktree in `.claude/worktrees/pr<number>` (listed in `.git/info/exclude`, so `git status` stays clean). Create it detached, then run `gh pr checkout <number>` inside it: that creates a local branch tracking the contributor's fork, so the push the maintainer runs at the end goes to the right place. Never fetch the head with `git fetch upstream pull/<number>/head:...`, which leaves the branch with no push remote.
- Give each worktree its own installs (`pnpm install` at the root, `composer update` in each touched package). Never link the main checkout's `vendor/` or `node_modules/` into a worktree: an installer that rewrites files in place propagates through the link and breaks every checkout at once.

## Making it merge-ready

- Preserve the contributor's authorship and ship one commit. Squash the PR into a single commit authored by the contributor: amend into their commit, or rebuild it with `git commit -C <their commit>`, which keeps their author. Update the commit message to cover what was added; a message must always match its diff.
- A bug that was there before, in code the pull request does not touch, gets its own pull request on 3.x. Start its description with "Found while reviewing #NNNN".
- When a fix lands on 2.x and 3.x needs a different shape, record the known merge-up resolution in the pull request description, under a `Merge-up to 3.x:` paragraph, so the merger does not have to rediscover it. When the notes are long, put them at the end of the description in a `<details><summary>Merge-up notes</summary>` block. Notes are long when they include a patch to apply after the merge-up. Put such a patch in a `diff` code block.
- Rebuild `dist/` after every rebase that touches `assets/src/`.
- fabbot can be stricter than the local style tool. It lints every file the PR touches, including lines the PR did not write, so old issues in a touched file fail this PR.
- Never run every package at once. PHP suites run per package: `cd src/<Package> && composer update && php vendor/bin/phpunit`, and the same from `src/<Package>/src/Bridge/<Bridge>` for a bridge. JS runs per package too: `cd src/<Package>/assets && pnpm run test:unit` (and `pnpm run test:browser` when the change affects browser behavior). After any change under `assets/src/`, run `pnpm run build` in that package and commit `dist/`; CI fails when `dist/` does not match a fresh build. If an assertion depends on the installed dependency version, use feature detection instead of assuming one version.
- The maintainer pushes; never run `git push` and never merge the pull request. Hand the branch back as exactly two lines:

    ```
    cd .claude/worktrees/pr<number>
    git push --force
    ```
- Update the PR's metadata to match what it has become: title and package prefix (`[LiveComponent]`), header table, description, labels and base. On a PR that sat, the header table can claim a feature the review turned into a fix, the description keeps wording the review already corrected, and the prefix can name the wrong package. Leave exactly one `Status:` label, and none the diff no longer justifies. A change that only touches tests is not a bug fix, even when it fixes a flaky test. Its `Bug fix?` row says `no`, and it gets no `Bug` label.
- Write the description for someone who never saw the discussion: the problem in one paragraph, the fix in one paragraph, and a before/after table for a behavior change. Cut what the diff already shows. The documentation itself ships in the same PR, under `src/<Package>/doc/`.
- Keep CHANGELOG entries to one line each, naming the new public surface and nothing more. Add a new entry at the end of the version's list, or next to the entries it relates to. Reasoning, comparison tables and usage guidance belong in the documentation. A CHANGELOG entry that has to explain itself is a sign the documentation entry is missing.
- Keep link definitions and their uses in sync when editing `.rst` docs: DOCtor-RST fails CI on a link definition nothing references.
- Apply the house rules to inherited content too: when amending someone else's commit, remove what the rules forbid instead of keeping it. An attribution trailer already in the contributor's commit is theirs: leave it unless the maintainer asks to remove it. Scan the added diff lines for violations before handing the branch over.

## House rules

- Write code comments sparingly, only where they add value the code cannot express. A test method or a test helper carries no docblock and no comment narrating it: its name and its assertions say what it checks. The comment that stays in a test is the one saying why a fixture looks wrong on purpose. Never reference issues or pull requests in code or tests.
- A prose docblock opens with one line that summarizes, then a blank line, then the details. Before reshaping a comment into that form, ask whether it should exist at all.
- Do not wrap prose at a column. A line ends where a sentence, a paragraph, a list item or a code sample ends, and a sentence stays on one line unless it runs very long, in which case it breaks where a clause ends: a line break has to mean something, and a column count is not a meaning. The same holds for a `@param` description.
- New `test*` methods follow their branch: no return type on 2.x, where fabbot rejects one; `: void` on 3.x, where php-cs-fixer's `void_return` rule adds it and fabbot's check is disabled.
- No em-dashes, no `Co-Authored-By` trailers, no credit to AI tools in what you write: code, commit messages, PR titles and bodies, review comments, issue comments.
- Private methods go at the end of the class, after all public and protected ones. Do not move existing ones in the same patch.
- Do not call a Symfony or third-party method or constructor with PHP named arguments, in a patch you write or in one you review. Parameter names are outside the backward compatibility promise except for the constructors of attribute classes (note 10 of https://symfony.com/doc/current/contributing/code/bc.html), so a renamed parameter breaks such a call in a minor release. Pass the intermediate defaults explicitly to reach a later optional parameter. Named arguments stay fine for attribute constructors and for PHP's own functions, whose parameter names are part of the language.
