# Changelog

## 1.2.4 — 2026-12-31

- Fix: `CachedSettingsProvider` treats every cache failure as a miss. It used to catch only the PSR-16 exception for an illegal key, so with the cache backend down `get()` threw, and `set()`/`remove()` threw after the change had been stored (#41).

## 1.2.3 — 2026-11-27

- Docs: the agent skill shows the key pattern with `\z` and says a missing value falls back to the definition default before the type default.

## 1.2.2 — 2026-11-22

- Mutation testing now counts code the tests execute without naming it in `#[Covers]`
  (`infection --with-uncovered`), with `PublicVisibility` off and signature defaults ignored
  as in the monorepo template; overall MSI 80% -> 100% (a test now kills the former `Settings::resolve()` LogicalAnd survivor). No `src/` changes.
- **Changed:** PHP 8.6 is supported: the `php` constraint is widened to
  `8.3 - 8.6` (#29). CI runs PHP 8.6 as a regular matrix entry; the
  backward-compatibility job runs on PHP 8.5.

## 1.2.1 — 2026-07-25

- Reject trailing newlines in setting-key validation: anchor `SettingKey::KEY_PATTERN`
  with `\z` instead of `$` (PCRE `$` matches before a trailing `\n`, which let
  `"<key>\n"` pass and reach providers/storage).

## 1.2.0 — 2026-07-25

- Ship an AI agent skill (`resources/skills/rasuvaeff-yii3-settings/SKILL.md` +
  `extra.skills` in composer.json): projects using the `llm/skills` Composer
  plugin get the skill synced into `.agents/skills/` automatically on install.

## 1.1.2 — 2026-06-30

- Add `/benchmarks` and `/Makefile` to `.gitattributes` export-ignore.
- Pin `testo/bridge-infection` to `0.1.6`: 0.1.7/0.1.8 (2026-06-29) misclassify failing tests as passed under mutants, producing false escapes in mutation testing.

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 1.1.1 — 2026-06-27

- Migrate test suite from PHPUnit to Testo. Internal change, no public API impact.

## 1.1.0 — 2026-06-14

- `CachedSettingsProvider` is now write-through: it implements
  `WritableSettingsProvider`. `set()`/`remove()` delegate to the inner provider
  and invalidate the cached entry for the key, so reads never observe a stale
  value after a write. The constructor is unchanged; when the inner provider is
  read-only, `set()`/`remove()` throw a `\LogicException`. Backward-compatible,
  additive change.

## 1.0.0 — 2026-06-13

Initial release.

- Typed settings core: `SettingDefinition` (key, type, default, secret flag, and
  optional presentation/policy metadata `label`/`group`/`help`/`choices`/`readonly`),
  `SettingKey` (validated), `SettingValue` (typed normalization), `SettingType` enum.
- Providers: `ConfigSettingsProvider`, `EnvSettingsProvider`, `ChainSettingsProvider`,
  `CachedSettingsProvider` (PSR-16 decorator). `SettingsProvider` /
  `WritableSettingsProvider` contracts.
- `Settings` facade: `string()`, `int()`, `float()`, `bool()`, `array()`, `has()`.
- `SettingsInspector` read-model: `describe()` and `describeAll()` returning
  `SettingState` (key, effective value, source, stored-override, secret, writable).
- Secret support: `Crypto\Cipher` interface (AEAD with associated data),
  `DecryptionException`, `UnknownEncryptionKeyException`.
- Exceptions: `InvalidSettingKeyException`, `SettingTypeMismatchException`,
  `UnknownSettingException`, `ReadonlySettingException`.

