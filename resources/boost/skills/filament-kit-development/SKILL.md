---
name: filament-kit-development
description: Build or update Filament 5 panels and resources that use sarmadict/filament-kit. Apply the kit's layout, record links, page actions, audit tracking, numeric state fields and permission conventions.
---

# Filament Kit development

Use the host application's resource base if it extends `Sarmadict\FilamentKit\Resources\LocalizedResource`. It may customize how domain records are named. The kit's service provider supplies the panel theme, views and English/Persian strings through package discovery. Application providers can supply the panel's own branding, fonts and navigation groups.

## Resource forms and tables

- Give each major entity a resource under `app/Filament/Resources/{Entity}` with a `Pages` directory. Organize the resource by model and navigation settings, form, table, relation managers, then custom methods. Keep application-specific field validation and relationships explicit.
- Set `$translationKey` for the entity. Define singular and plural labels in the application's `admin.resources` translations. Keep translated text in the project's language directory (Fluenty uses `resources/lang`). The kit supplies translations for its shared controls.
- Keep the root schema at `columns(1)`. When the model has state, place `static::stateToggle()` first. Use `static::formColumns(main: [...], sidebar: [...])` for the responsive 9/3 split. Pass `mainColumnSpan: 8` for 8/4. On small screens the panels stack.
- Group related fields inside `static::formSection($heading)->schema([...])`, one field per row. Keep secondary panels collapsed where appropriate. An option list can use its own internal columns. Put `static::auditSection()` in the sidebar when the model tracks authors and timestamps.
- Extend the kit's `Resources\Pages\CreateRecord`, `EditRecord` and `ViewRecord`. Create and edit actions appear at the top end and submit the form by ID. Extend the parent's header actions when adding buttons. Edit and view pages combine the general tab and relation managers.
- Reuse `idColumn()`, `stateToggleColumn()` and `createdAtColumn()` where applicable. The shared table searches the primary key, sorts descending by it and defaults to 50 rows per page. The creation date column is sortable and initially hidden. Keep entity-specific columns, ordering, filters and soft-delete behavior. The inline state toggle must enforce `canEdit($record)`.
- Use numeric backed enums with Eloquent casts for predefined values. Implement Filament's `HasLabel` for translations, and `HasColor` or `HasIcon` when needed. Pass the enum class to `options()` and `enum()` and use an enum case for a default. For RTL forms set URL, email, English title and technical identifier inputs to `dir="ltr"`.
- The layout, audit, state and related-record concerns are included in the kit resource. Import individual concerns only when the resource uses another base. Keep business logic in domain services or models.

## Link related records wherever they are shown

Use the related record's resource in the current panel. Link to its edit form when the actor can edit, otherwise to its view page when the actor can view. Without an accessible destination, render the label as plain text. Keep the relationship label visible when other controls are disabled.

- In a list or relation-manager table, eager-load the relation. On its displayed column use `->url(fn ($record) => static::relatedRecordUrl($record->author))->openUrlInNewTab()`. In a relation manager use the host resource's public helper. Where the whole row already has a destination, keep the relation column linked to its own record.
- On an editable belongs-to selector, add `->live()->hintAction(static::relatedRecordAction('author_id', Author::class))`. Updating the selection must update the link. Use `relatedRecordEntry('author_id', Author::class, $label)` for a read-only related record, and `relatedRecordsEntry('authors', Author::class, $label)` alongside a multiple selector.
- Give each selected record a descriptive title. Keep related destinations in a new tab so an unsaved form stays open. Ensure derived ancestor IDs and read-only link entries are excluded from submitted changes. Use relation managers under the parent for managing collections.
- When the project uses a media registry, use its picker in the relevant translated section and save the media ID through an explicit relation. Keep multiple attachments on a relationship or pivot and resolve URLs through the media system. Preserve the registry's own upload control and rich-editor integration.

## Model and permission conventions

- For stateful, audited entities, use the kit's `Models\Concerns\HasState` and `HasCreatorAndUpdater`. Include a boolean `state` column, nullable author foreign keys, timestamps and soft deletes where applicable. Cast state to `Sarmadict\FilamentKit\Enums\State`. Declare each trait separately, before properties. Group overrides/casts, relationships, scopes, accessors, then other methods. Keep major tables in their own migrations.
- Leave author stamping to model events. Audit authors can be soft deleted. Audit fields are read-only, hidden on create and excluded from saves. Keep mass assignment guarded, and pass only authorized and validated fields to the kit's resource pages.
- For apps using the kit's role-based policies, use plural kebab-case resource prefixes and kebab-case actions, such as `media-files.view-any`, `media-files.force-delete` and `admin.access`. Keep the host's permission catalogue, role UI, concrete policies and seeder in sync. Map hyphens to underscores when looking up snake-case translation keys. Group permissions by the prefix before the dot.
- The shared policy supports view-any, view, create, update, delete, restore, force-delete and reorder. Preserve per-record restrictions for bulk operations. Cover authorized and denied cases, including a selection containing both allowed and protected rows.
- Exercise state saving, audit immutability, related URLs and page actions with the host's normal Filament tests. Run the project's formatter and follow its CLI and migration workflow.
