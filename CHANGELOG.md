# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]
### Changed
- Role filter lookups used with `CONTAINS`, `STARTS WITH`, `ENDS WITH` and `LIKE` are used as resolved in Hive LIKE patterns, which take no `ESCAPE` clause.

## [0.1.1] - 2026-11-18
- The Hive connector runs on Laravel 13.
- Stability and reliability improvements.
