<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Repository;

use App\Example;
use App\UxPackage;

class ExampleRepository
{
    /**
     * @var list<Example>
     */
    private array $examples;

    public function __construct()
    {
        $this->examples = [
            new Example(UxPackage::Autocomplete, 'Autocomplete (with AJAX)', 'An autocomplete form field, by fetching results with AJAX.', 'app_ux_autocomplete_with_ajax'),
            new Example(UxPackage::Autocomplete, 'Autocomplete (with AJAX, multiple)', 'A multiple autocomplete form field, by fetching results with AJAX, with the already selected options excluded.', 'app_ux_autocomplete_with_ajax_multiple'),
            new Example(UxPackage::Autocomplete, 'Autocomplete (without AJAX)', 'An autocomplete form field, by using the choses from the choice type field.', 'app_ux_autocomplete_without_ajax'),
            new Example(UxPackage::Autocomplete, 'Autocomplete (custom controller)', 'An autocomplete form field, with a custom Stimulus controller for AJAX results.', 'app_ux_autocomplete_custom_controller'),
            new Example(UxPackage::CalendarLink, 'Basic event', 'A simple calendar event with a title, dates, description and location, rendered as links for Google, Outlook, Office 365 and iCalendar.', 'app_ux_calendar_link_basic'),
            new Example(UxPackage::CalendarLink, 'All-day event', 'An all-day calendar event rendered as links across providers.', 'app_ux_calendar_link_all_day'),
            new Example(UxPackage::CalendarLink, 'Recurring event', 'A recurring calendar event (daily, 5 occurrences) — only Google and the iCalendar file expose the recurrence.', 'app_ux_calendar_link_recurrence'),
            new Example(UxPackage::CalendarLink, 'Event with reminders', 'A calendar event with two reminders (15 minutes and 1 hour before), exposed in the iCalendar file as VALARM blocks.', 'app_ux_calendar_link_reminders'),
            new Example(UxPackage::ChartJs, 'Line chart without options', 'A basic line chart displaying monthly data without additional options.', 'app_ux_chartjs_without_options'),
            new Example(UxPackage::ChartJs, 'Line chart with options', 'A line chart with custom options (showLines: false) that displays data points without connecting lines.', 'app_ux_chartjs_with_options'),
            new Example(UxPackage::ChartJs, 'Pie chart', 'A pie chart displaying data distribution across different categories.', 'app_ux_chartjs_pie'),
            new Example(UxPackage::ChartJs, 'Pie chart with options', 'A pie chart with custom options to control the appearance and behavior.', 'app_ux_chartjs_pie_with_options'),
            new Example(UxPackage::Cropperjs, 'Image cropper', 'Crop an image with Cropper.js using default options.', 'app_ux_cropperjs_crop'),
            new Example(UxPackage::Cropperjs, 'Image cropper with aspect ratio', 'Crop an image with a fixed 16:9 aspect ratio constraint.', 'app_ux_cropperjs_crop_with_aspect_ratio'),
            new Example(UxPackage::Css, 'Styles with css()', 'Padding, a responsive margin and a hover color from css(), and a color only known at runtime, kept by static_css.', 'app_ux_css_basic'),
            new Example(UxPackage::Css, 'Conditions with css()', 'Focus, active, disabled, checked, group hover and dark mode styles, a hover nested in a breakpoint, and a conditional value.', 'app_ux_css_conditions'),
            new Example(UxPackage::Dropzone, 'Single file upload', 'Upload one file, with a preview and a clear button.', 'app_ux_dropzone_single'),
            new Example(UxPackage::Dropzone, 'Multiple file upload', 'Upload several files at once: accumulate across picks, preview each, and remove individually.', 'app_ux_dropzone_multiple'),
            new Example(UxPackage::LiveComponent, 'Examples filtering', 'On this page, you can filter all examples by query terms, and observe how the UI and URLs update during and after processing.', 'app_home'),
            new Example(UxPackage::LiveComponent, 'Counter', 'A basic counter that you can increment or decrement.', 'app_ux_live_component_counter'),
            new Example(UxPackage::Turbo, 'Turbo Drive navigation', 'Navigate between pages without full page reload using Turbo Drive.', 'app_ux_turbo_drive'),
            new Example(UxPackage::Turbo, 'Turbo Frame', 'A scoped section that navigates independently from the rest of the page.', 'app_ux_turbo_frame'),
            new Example(UxPackage::Turbo, 'Turbo Stream after form submit', 'Update page content with Turbo Streams after a form submission.', 'app_ux_turbo_stream'),
            new Example(UxPackage::Turbo, 'Turbo Broadcast — Books', 'Create, update and remove a Doctrine entity, broadcasted to all clients via Mercure.', 'app_ux_turbo_broadcast_books'),
            new Example(UxPackage::Turbo, 'Turbo Broadcast — Artists & Songs', 'Broadcast updates using Expression Language topics, scoped per artist.', 'app_ux_turbo_broadcast_artists'),
            new Example(UxPackage::Turbo, 'Turbo Broadcast — Artist via Song', 'Broadcast updates of a Doctrine entity stored as a Proxy.', 'app_ux_turbo_broadcast_artist_from_song'),
            new Example(UxPackage::LiveComponent, 'Registration form', 'A registration form with live validation using Symfony Forms and the Validator component.', 'app_ux_live_component_registration_form'),
            new Example(UxPackage::LiveComponent, 'Paginated fruits list', 'A paginated list of fruits, where the current page is persisted in the URL as a path parameter.', 'app_ux_live_component_fruits'),
            new Example(UxPackage::LiveComponent, 'With DTO', 'A live component that uses a DTO to encapsulate its state.', 'app_ux_live_component_with_dto'),
            new Example(UxPackage::LiveComponent, 'With DTO Collection', 'A live component that uses a collection of Data Transfer Objects (DTOs) to encapsulate its state.', 'app_ux_live_component_with_dto_collection'),
            new Example(UxPackage::LiveComponent, 'With DTO and Serializer', 'A live component that uses a DTO along with the Symfony Serializer component.', 'app_ux_live_component_with_dto_and_serializer'),
            new Example(UxPackage::LiveComponent, 'With DTO and custom Hydration/Dehydration methods', 'A live component that uses a DTO along with custom methods to hydrate/dehydrate the DTO.', 'app_ux_live_component_with_dto_and_custom_hydration_methods'),
            new Example(UxPackage::LiveComponent, 'With DTO and dedicated HydrationExtension', 'A live component that uses a DTO along with dedicated HydrationExtension to hydrate/dehydrate the DTO.', 'app_ux_live_component_with_dto_and_hydration_extension'),
            new Example(UxPackage::LiveComponent, 'Item list', 'A live component with LiveProp, LiveAction and LiveArg.', 'app_ux_live_component_item_list'),
            new Example(UxPackage::LiveComponent, 'With aliased LiveProps', 'A live component with LiveProps statically and dynamically aliased.', 'app_ux_live_component_with_aliased_live_props'),
            new Example(UxPackage::LiveComponent, 'With a child form', 'A live component that re-renders around a child live component whose root element is a form with a field named "id".', 'app_ux_live_component_with_form_child'),
            new Example(UxPackage::LiveComponent, 'Form submitted through Turbo', 'A live form with stateless CSRF protection, submitted through Turbo to a regular controller.', 'app_ux_live_component_turbo_form'),
            new Example(UxPackage::LiveComponent, 'Form submitted through Turbo, with morphing', 'A live form with stateless CSRF protection, on a page that Turbo refreshes by morphing.', 'app_ux_live_component_turbo_form_morph'),
            new Example(UxPackage::LiveComponent, 'With a redirect to an anchor', 'A live component whose action redirects to an anchor of the current page, without Turbo.', 'app_ux_live_component_redirect_to_anchor'),
            new Example(UxPackage::Map, 'Basic map (Leaflet)', 'A basic map centered on Paris with zoom level 12', 'app_ux_map_basic', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'Basic map (Google)', 'A basic map centered on Paris with zoom level 12', 'app_ux_map_basic', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'Basic map (MapLibre)', 'A basic map centered on Paris with zoom level 12', 'app_ux_map_basic', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With markers, fit bounds (Leaflet)', 'A map with 2 markers, and the bounds are automatically adjusted to fit both markers', 'app_ux_map_with_markers_and_fit_bounds_to_markers', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With markers, fit bounds (Google)', 'A map with 2 markers, and the bounds are automatically adjusted to fit both markers', 'app_ux_map_with_markers_and_fit_bounds_to_markers', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With markers, fit bounds (MapLibre)', 'A map with 2 markers, and the bounds are automatically adjusted to fit both markers', 'app_ux_map_with_markers_and_fit_bounds_to_markers', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With markers, zoomed on Paris (Leaflet)', 'A map with 2 markers (Paris and Lyon), zoomed on Paris', 'app_ux_map_with_markers_and_zoomed_on_paris', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With markers, zoomed on Paris (Google)', 'A map with 2 markers (Paris and Lyon), zoomed on Paris', 'app_ux_map_with_markers_and_zoomed_on_paris', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With markers, zoomed on Paris (MapLibre)', 'A map with 2 markers (Paris and Lyon), zoomed on Paris', 'app_ux_map_with_markers_and_zoomed_on_paris', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With markers and info windows (Leaflet)', 'A map with 2 markers (Paris and Lyon), each with an info window', 'app_ux_map_with_markers_and_info_windows', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With markers and info windows (Google)', 'A map with 2 markers (Paris and Lyon), each with an info window', 'app_ux_map_with_markers_and_info_windows', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With markers and info windows (MapLibre)', 'A map with 2 markers (Paris and Lyon), each with an info window', 'app_ux_map_with_markers_and_info_windows', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With custom icon markers (Leaflet)', 'A map with 3 markers (Paris, Lyon, Bordeaux), each with a custom icon', 'app_ux_map_with_markers_and_custom_icons', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With custom icon markers (Google)', 'A map with 3 markers (Paris, Lyon, Bordeaux), each with a custom icon', 'app_ux_map_with_markers_and_custom_icons', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With custom icon markers (MapLibre)', 'A map with 3 markers (Paris, Lyon, Bordeaux), each with a custom icon', 'app_ux_map_with_markers_and_custom_icons', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With polygons (Leaflet)', 'A map with two polygons, one that covers main cities in Italy, and one weird shape on France', 'app_ux_map_with_polygons', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With polygons (Google)', 'A map with two polygons, one that covers main cities in Italy, and one weird shape on France', 'app_ux_map_with_polygons', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With polygons (MapLibre)', 'A map with two polygons, one that covers main cities in Italy, and one weird shape on France', 'app_ux_map_with_polygons', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With polylines (Leaflet)', 'A map with two polylines: one through Paris/Lyon/Marseille/Bordeaux, and the other one through Rennes/Nantes/Tours', 'app_ux_map_with_polylines', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With polylines (Google)', 'A map with two polylines: one through Paris/Lyon/Marseille/Bordeaux, and the other one through Rennes/Nantes/Tours', 'app_ux_map_with_polylines', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With polylines (MapLibre)', 'A map with two polylines: one through Paris/Lyon/Marseille/Bordeaux, and the other one through Rennes/Nantes/Tours', 'app_ux_map_with_polylines', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With circles (Leaflet)', 'A map with two circles: one centered on Paris, the other on Lyon', 'app_ux_map_with_circles', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With circles (Google)', 'A map with two circles: one centered on Paris, the other on Lyon', 'app_ux_map_with_circles', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With circles (MapLibre)', 'A map with two circles: one centered on Paris, the other on Lyon', 'app_ux_map_with_circles', ['renderer' => 'maplibre']),
            new Example(UxPackage::Map, 'With rectangles (Leaflet)', 'A map with two rectangles: one from Paris to Lille, the other from Lyon to Bordeaux', 'app_ux_map_with_rectangles', ['renderer' => 'leaflet']),
            new Example(UxPackage::Map, 'With rectangles (Google)', 'A map with two rectangles: one from Paris to Lille, the other from Lyon to Bordeaux', 'app_ux_map_with_rectangles', ['renderer' => 'google']),
            new Example(UxPackage::Map, 'With rectangles (MapLibre)', 'A map with two rectangles: one from Paris to Lille, the other from Lyon to Bordeaux', 'app_ux_map_with_rectangles', ['renderer' => 'maplibre']),
            new Example(UxPackage::React, 'Basic React Component', 'A basic React component that displays a welcoming message', 'app_ux_react_index'),
            new Example(UxPackage::Router, 'Generate paths and URLs', 'Generate paths, localized paths and absolute URLs in JavaScript', 'app_ux_router_basic'),
            new Example(UxPackage::Translator, 'Basic translation', 'A simple translation example using the Translator component', 'app_ux_translator_basic'),
            new Example(UxPackage::Translator, 'Translation with parameter', 'Translation example with dynamic parameters', 'app_ux_translator_with_parameter'),
            new Example(UxPackage::Translator, 'ICU Translation with `select` argument', 'ICU message format example using the `select` argument', 'app_ux_translator_icu_select'),
            new Example(UxPackage::Translator, 'ICU Translation with `plural` argument', 'ICU message format example using the `plural` argument', 'app_ux_translator_icu_plural'),
            new Example(UxPackage::Translator, 'ICU Translation with `selectordinal` argument', 'ICU message format example using the `selectordinal` argument', 'app_ux_translator_icu_selectordinal'),
            new Example(UxPackage::Translator, 'ICU Translation with `date` and `time` arguments', 'ICU message format example using `date` and `time` arguments', 'app_ux_translator_icu_date_time'),
            new Example(UxPackage::Translator, 'ICU Translation with `number` and `percent` arguments', 'ICU message format example using `number` and `percent` arguments', 'app_ux_translator_icu_number_percent'),
            new Example(UxPackage::Translator, 'ICU Translation with `number` and `currency` arguments', 'ICU message format example using `number` and `currency` arguments', 'app_ux_translator_icu_number_currency'),
            new Example(UxPackage::Upload, 'Single file', 'A compact upload field for one file; a file up to the chunk size is sent in one request.', 'app_ux_upload_single'),
            new Example(UxPackage::Upload, 'Multiple files', 'The same field accepting several files at once.', 'app_ux_upload_multiple'),
            new Example(UxPackage::Upload, 'Manual start', 'Uploads wait for the start button instead of beginning on selection.', 'app_ux_upload_manual'),
            new Example(UxPackage::Upload, 'Minimal form theme', 'A form theme that empties every optional presentation block.', 'app_ux_upload_minimal_theme'),
            new Example(UxPackage::Upload, 'Chunked form submission', 'A chunked upload submitted with a required title: the server reads the stored file, and a validation error keeps the upload.', 'app_ux_upload_form'),
            new Example(UxPackage::Upload, 'Image gallery', 'A drop area with image previews for up to three files, submitted in one form.', 'app_ux_upload_gallery'),
            new Example(UxPackage::Upload, 'File validation', 'An image field checked in the browser, then by the server policy and an application listener.', 'app_ux_upload_validation'),
            new Example(UxPackage::Vue, 'Basic Vue Component', 'A basic Vue component that displays a welcoming message', 'app_ux_vue_index'),
        ];
    }

    /**
     * @return list<Example>
     */
    public function findAll(): array
    {
        return $this->examples;
    }

    /**
     * @return array<string, list<Example>>
     */
    public function findAllGroupedByPackage(?string $query = null): array
    {
        $grouped = [];
        $examples = $this->examples;

        if (null !== $query) {
            $query = strtolower($query);
            $examples = array_filter($examples,
                static fn (Example $example) => false !== mb_stripos($example->uxPackage->name.' '.$example->name.' '.$example->description, $query)
            );
        }

        foreach ($examples as $example) {
            $grouped[$example->uxPackage->value][] = $example;
        }

        return $grouped;
    }

    public function findOneByRoute(string $routeName): ?Example
    {
        return array_find($this->examples, static fn ($example) => $example->routeName === $routeName);
    }

    public function findOneByName(string $name): ?Example
    {
        return array_find($this->examples, static fn ($example) => $example->name === $name);
    }
}
