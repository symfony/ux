# CHANGELOG

## 3.10.0

- Fix the Tom Select widget disappearing when Turbo 8 morphs the page (for example after an invalid form submission with `turbo_refresh_method('morph')`, or with a morph Turbo Stream or Turbo Frame): the widget is now rebuilt.
- Escape the `loading_more_text`, `no_results_found_text`, `no_more_results_text` and `create_option_text` messages, like the other texts of the dropdown.
  **BC note:** HTML in these messages is now displayed as text. To keep HTML, replace the Tom Select `render` templates in an `autocomplete:pre-connect` listener.

## 3.9.1

- Load the submitted entities with a query on the field of a mapped `choice_value`, instead of loading all the entities of the query builder.
  **BC note:** the submitted value is now compared with the value stored in this field, so a getter that changes this value doesn't find the choice anymore.
- Serve an autocomplete field only on the route configured in its attribute (security fix).
  **BC note:** other routes now return a 404 for the field, like a route given with the `autocomplete_url` option. The attribute must use the name of the route, not one of its aliases.
- Keep floats distinct from integers in the checksum of the extra options.
- Bind the checksum of the extra options to the path of the autocomplete endpoint, so that the endpoint of a field refuses the extra options of another field (security fix).
- Keep the extra options that a field sets by default when the autocomplete request has none.
- Throw when rendering a field with extra options while the secret is empty, instead of signing the options with an empty key.

## 3.9.0

- Restrict the results of an Ajax-powered entity field to its `choices` when this option is set.
  **BC note:** the endpoint of a field that sets `choice_filter` now throws a `LogicException`, since it cannot apply this option. Use `query_builder` or `filter_query` instead.

## 3.7.0

- Support the `preferred_choices` option in Ajax-powered fields: the preferred choices are listed first
- Exclude the already selected options from the AJAX results of a multiple autocomplete field, so that the other options remain reachable

## 3.5

- Add support for Symfony 8.2's standalone `AssetMapperBundle`
- Translate the `optgroup` labels returned by the AJAX endpoint, so `group_by` can use translation keys
- Add `EntityAutocompleterInterface::getTranslationDomain()` to choose the translation domain used for the `optgroup` labels
- Decouple the package from Doctrine ORM: add `AutocompleterInterface`, `OptionsAwareAutocompleterInterface`, `AutocompleteChoiceType` and `#[AsAutocompleteField]` so any data source can back an autocomplete field. The Doctrine ORM API stays fully supported
- Add the `ux_autocomplete` route, served by `AutocompleteController`. The `ux_entity_autocomplete` route alias is deprecated
- Add a `max_options` option to control how many options the dropdown displays at once
- Add support for Twig 4

## 3.2

- Fix the XSS vulnerability fix introduced in 3.1, which was broken on PostgreSQL. See section 2.36.2 below for details.

## 3.1

- Use `hash_equals()` to compare the `extra_options` checksum to prevent timing attacks
- Fix XSS vulnerability where data returned from AJAX endpoints was rendered without HTML escaping.
  See section 2.36 below for details.

## 3.0

- Minimum required Symfony version is now 7.4
- Minimum required PHP version is now 8.4
- Remove `ParentEntityAutocompleteType` in favor of `BaseEntityAutocompleteType`
- Remove `ExtraLazyChoiceLoader` in favor of `Symfony\Component\Form\ChoiceList\Loader\LazyChoiceLoader` from Symfony Form >=7.2
- Add parameter `$security` to `AutocompleteResultsExecutor::__construct()`
- Remove BC layer for `EntityAutocompleterInterface::getAttributes()` and `EntityAutocompleterInterface::getGroupBy()`

## 2.36.2

- Fix the autocomplete search query throwing an exception on PostgreSQL because of
  the `ESCAPE '\'` clause introduced in 2.36; a backslash-free LIKE escape character is now used.

## 2.36

- Escape LIKE wildcards (`%` and `_`) in the autocomplete search query so user
  input can no longer alter the matching behavior of the generated SQL query.
- Fix XSS vulnerability where data returned from AJAX endpoints was rendered without HTML escaping.
  Values from the `text` field of AJAX responses are now escaped by default.

    **Possible BC break**: if your endpoint legitimately returns HTML in the `text` field (e.g., for rich content), opt in via the `options_as_html` option:

    ```diff
     #[AsEntityAutocompleteField]
     class IngredientAutocompleteType extends AbstractType
     {
         public function configureOptions(OptionsResolver $resolver): void
         {
             $resolver->setDefaults([
                 'class' => Ingredient::class,
    +            'options_as_html' => true,
             ]);
         }
     }
    ```

## 2.35

- Add `reset_on_focus` option to clear and reload options when the autocomplete field regains focus

## 2.30

- Ensure compatibility with PHP 8.5

## 2.29.0

- Add Symfony 8 support

## 2.28.0

- Default plugins like `clear_button` or `remove_button` can now be removed when setting their value to `false` in the `tom_select_options.plugins` option, for example:

```php
<?php
#[AsEntityAutocompleteField]
class IngredientAutocompleteType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'class' => Ingredient::class,
            'tom_select_options' => [
                'plugins' => [
                    'clear_button' => false, // Disable the clear button
                    'remove_button' => false, // Disable the remove button
                ],
            ],
        ]);
    }

    public function getParent(): string
    {
        return BaseEntityAutocompleteType::class;
    }
}
```

## 2.25.0

- Escape `querySelector` dynamic selector with `CSS.escape()` #2663

## 2.23.0

- Deprecate `ExtraLazyChoiceLoader` in favor of `Symfony\Component\Form\ChoiceList\Loader\LazyChoiceLoader`
- Reset TomSelect when updating url attribute #1505
- Add `EntityAutocompleterInterface::getAttributes()` method to define additional attributes for autocomplete results #2541

## 2.22.0

- Take `labelField` TomSelect option into account #2382

## 2.21.0

- Translate the `option_create` option from TomSelect with remote data setup #2279
- Add one missing Dutch translation #2279

## 2.20.0

- Translate the `option_create` option from TomSelect #2108

## 2.17.0

- Allow `choice_value` option in entity autocomplete fields #1723

## 2.16.0

- Missing translations added for many languages #1527 #1528 #1535

## 2.15.0

- Add doctrine/orm 3 support #1468
- Allow passing extra options to the autocomplete fields #1322
- Fix 2 bugs where TomSelect would reset when not necessary #1502
- Add one missing German translation #1521

## 2.14.0

- Fixed behavior of Autocomplete when the underlying `select` or `option`
  elements were modified to hopefully, more reliably, reset the autocomplete
  instance. This is particularly important with LiveComponents.
- Add support for the `render.loading_more` Tom Select Virtual Scroll option (`loading_more_text`)
- Avoid losing the selected options when the Stimulus component is disconnected
  and reconnected to the DOM.
- Added `tom-select/dist/css/tom-select.bootstrap4.css` to `autoimport` - this
  will cause this to appear in your `controllers.json` file by default, but disabled
  see.
- Allow passing `extra_options` key in an array passed as a `3rd` argument of the `->add()` method.
  It will be used during the Ajax call to fetch results.

## 2.13.2

- Revert "Change JavaScript package to `type: module`"

## 2.13.0

- Add new BaseEntityAutocompleteType
- Drop symfony 5.4 support.
- Add Symfony 7 support.
- Change JavaScript package to `type: module`

## 2.9.0

- Add support for symfony/asset-mapper

## 2.8.0

- The autocomplete now watches for update to any `option` elements inside of
  it change, including the empty / placeholder element. Additionally, if the
  `select` or `input` element's `disabled` attribute changes, the autocomplete
  instance will update accordingly. This makes Autocomplete work correctly inside
  of a LiveComponent. This functionality does _not_ work for `multiple` selects.

- Added support for using [OptionGroups](https://tom-select.js.org/examples/optgroups/).

## 2.7.0

- Add `assets/src` to `.gitattributes` to exclude them from the installation

- Fix minCharacters option default value handling when using a falsy value like 0.

- Fix TypeScript types

- Add a new `route` parameter to `AsEntityAutocompleteField`, which allows to choose another route for Ajax calls.

- Fix minCharacters option default value handling when using a falsy value like 0.

- Fix TypeScript types

- Add a way to detect if a field is an "autocomplete" field in form themes - #608

## 2.6.0

- [BC BREAK]: The path to `routes.php` changed and you should update your
  route import accordingly:

```diff
# config/routes/ux_autocomplete.yaml
ux_autocomplete:
-    resource: '@AutocompleteBundle/Resources/routes.php'
+    resource: '@AutocompleteBundle/config/routes.php'
    prefix: '/autocomplete'
```

- Add support for `tom-select` version `2.2.2` and made this the minimum-supported
  version.
- Added support for the `preload` TomSelect option.
- Fix don't add WHERE IN criteria without params (#561).
- Fix issue where `max_results` was not passed as a Stimulus value (#538).
- Add all possible stylesheets for tom-select to the autoimport to choose from.

## 2.5.0

- Automatic pagination support added: if the query would return more results
  than your limit, when the user scrolls to the bottom of the options, it will
  make a second Ajax call to load more.

- Added `max_results` option to limit the number of results returned by the
  Ajax endpoint - #478.

- Support added for setting the required minimum search query length (defaults to 3) (#492)

- Fix support for more complex ids, like UUIDs - #494.

- Fixed bug where sometimes an error could occur in the Ajax call related to
  the label - #520.

## 2.4.0

- Component added!
