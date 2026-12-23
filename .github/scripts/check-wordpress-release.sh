#!/usr/bin/env bash
set -euo pipefail

fail() {
  echo "$*" >&2
  exit 1
}

stable_tag() {
  sed -nE 's/^Stable tag:[[:space:]]*([^[:space:]]+)[[:space:]]*$/\1/p'
}

mode=${1:-}
case "$mode" in
  deploy|listing) ;;
  *) fail 'Expected deploy or listing.' ;;
esac

version_pattern='^(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)\.(0|[1-9][0-9]*)$'
version=$(stable_tag < readme.txt)
plugin_version=$(sed -nE 's/^[[:space:]]*Version:[[:space:]]*([^[:space:]]+)[[:space:]]*$/\1/p' comments-like-dislike.php)
runtime_version=$(sed -nE "s/.*define\('CLD_VERSION', '([^']+)'\).*/\1/p" comments-like-dislike.php)

[[ "$version" =~ $version_pattern && "$version" == "$plugin_version" && "$version" == "$runtime_version" ]] ||
  fail 'Stable tag, plugin Version, and CLD_VERSION must use the same X.Y.Z value.'

if [[ "$mode" == deploy ]]; then
  [[ "${2:-}" == "$version" ]] || fail "Release tag must be $version."
  git merge-base --is-ancestor HEAD refs/remotes/origin/main ||
    fail 'The release commit must be in main.'
fi

svn_url='https://plugins.svn.wordpress.org/comments-like-dislike'
published_readme=$(svn cat --non-interactive "$svn_url/trunk/readme.txt")
published_version=$(stable_tag <<< "$published_readme")
[[ "$published_version" =~ $version_pattern ]] ||
  fail 'Could not determine the current WordPress.org stable version.'

if [[ "$mode" == listing ]]; then
  [[ "$version" == "$published_version" ]] ||
    fail "Listing updates require the published stable version ($published_version)."
  svn info --non-interactive "$svn_url/tags/$version" > /dev/null
else
  highest_version=$(printf '%s\n%s\n' "$published_version" "$version" | sort -V | tail -n 1)
  [[ "$version" != "$published_version" && "$version" == "$highest_version" ]] ||
    fail "Release version must be newer than $published_version."
  svn_tags=$(svn list --non-interactive "$svn_url/tags/")
  if grep -Fxq "$version/" <<< "$svn_tags"; then
    fail "WordPress.org already has a tag for $version."
  fi
fi

echo "Verified $mode for $version (WordPress.org stable version $published_version)."
