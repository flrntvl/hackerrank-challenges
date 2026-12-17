# HackerRank Challenges

[![HackerRank profile](https://img.shields.io/badge/HackerRank-flrntvl-2EC866?logo=hackerrank&logoColor=white)](https://www.hackerrank.com/profile/flrntvl)

My personal solutions to [HackerRank](https://www.hackerrank.com) challenges.

> [!WARNING]
> **Please don't use these solutions to pass the challenges yourself.**
> Copying a solution teaches you nothing and spoils the challenge. HackerRank is only worth it if you struggle through the problems on your own. Try first, and come back here only to compare approaches once you've solved the challenge.

## Why this repo exists

- **Staying sharp**: solving challenges regularly keeps my algorithmic thinking and my knowledge of each language's syntax in shape.
- **Keeping a record**: it's a log of what I've solved and how I approached each problem.
- **Sharing my approach**: anyone curious about how I tackle problems is welcome to have a look.

All solutions are written by hand, without AI assistance.

## Structure

Solutions are grouped by language, then by domain and subdomain, following HackerRank's own practice tracks. For example:

```
php/
├── algorithms/
│   ├── warmup/
│   │   ├── solve-me-first.php
│   │   └── ...
│   ├── implementation/
│   │   └── ...
│   └── ...
└── data-structures/
    └── ...
```

- One file per challenge.
- Each file contains a link to the challenge in a comment at the top. The problem statements are not copied here.

### File naming

Files are named after the challenge's slug on HackerRank, the part of the URL after `/challenges/`:

- `https://www.hackerrank.com/challenges/solve-me-first/problem` → `solve-me-first`;
- domain and subdomain folders use the same kebab-case style (`data-structures`, `linked-lists`);
- the extension is the language's usual one (`.php`, `.py`, `.sql`…).

| Challenge | Domain / Subdomain | Difficulty | File |
|---|---|---|---|
| Solve Me First | Algorithms / Warmup | Easy | `php/algorithms/warmup/solve-me-first.php` |
| Simple Array Sum | Algorithms / Warmup | Easy | `php/algorithms/warmup/simple-array-sum.php` |

## Environment

- **PHP**: solutions target PHP 8 and use `declare(strict_types=1);`.

## Commit conventions

Commits follow [Conventional Commits](https://www.conventionalcommits.org): `type(scope): description`, in the imperative mood, lowercase, with no trailing period.

For solutions, the scope matches the folder path (`<language>/<domain>/<subdomain>`):

| Type | Use | Example |
|---|---|---|
| `feat` | New solution | `feat(php/algorithms/warmup): solve 'Solve Me First'` |
| `refactor` | Improved solution | `refactor(php/algorithms/warmup): simplify 'Simple Array Sum'` |
| `fix` | Corrected solution | `fix(php/algorithms/implementation): handle empty input in 'Grading Students'` |
| `docs` | README and documentation | `docs: update structure section` |
| `chore` | Maintenance, config, license | `chore: add MIT license` |

## Disclaimer

This repository is not affiliated with or endorsed by HackerRank. The challenges belong to their respective authors. Only the solutions are mine.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE).
