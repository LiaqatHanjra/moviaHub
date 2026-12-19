export function contentDetailPath(item) {
  return `/${item.type === 'tvshow' ? 'series' : 'movie'}/${item.id}`;
}
