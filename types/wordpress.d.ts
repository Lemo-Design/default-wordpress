/**
 * WordPress Type Definitions
 * Provides TypeScript support for WordPress functions and objects
 */

declare global {
  // WordPress global functions
  function wp_enqueue_script(
    handle: string,
    src?: string,
    deps?: string[],
    ver?: string | boolean | null,
    in_footer?: boolean
  ): void;

  function wp_enqueue_style(
    handle: string,
    src?: string,
    deps?: string[],
    ver?: string | boolean | null,
    media?: string
  ): void;

  function get_template_directory_uri(): string;
  function get_template_directory(): string;
  function get_stylesheet_directory_uri(): string;
  function get_stylesheet_directory(): string;

  // WordPress objects
  interface WP_Post {
    ID: number;
    post_title: string;
    post_content: string;
    post_excerpt: string;
    post_status: string;
    post_type: string;
    post_date: string;
    post_modified: string;
    post_author: number;
    post_name: string;
    post_parent: number;
    guid: string;
    menu_order: number;
    comment_status: string;
    ping_status: string;
    to_ping: string;
    pinged: string;
    post_content_filtered: string;
    post_mime_type: string;
    comment_count: number;
    filter: string;
  }

  interface WP_User {
    ID: number;
    user_login: string;
    user_pass: string;
    user_nicename: string;
    user_email: string;
    user_url: string;
    user_registered: string;
    user_activation_key: string;
    user_status: number;
    display_name: string;
    user_firstname: string;
    user_lastname: string;
    user_description: string;
    user_level: number;
    user_levels: string[];
    user_login_time: string;
    user_pass_time: string;
    user_pass_temp: string;
    user_nicename_time: string;
    user_email_time: string;
    user_url_time: string;
    user_registered_time: string;
    user_activation_key_time: string;
    user_status_time: string;
    display_name_time: string;
    user_firstname_time: string;
    user_lastname_time: string;
    user_description_time: string;
    user_level_time: string;
    user_levels_time: string;
    user_login_temp: string;
    user_pass_temp_time: string;
    user_nicename_temp: string;
    user_email_temp: string;
    user_url_temp: string;
    user_registered_temp: string;
    user_activation_key_temp: string;
    user_status_temp: string;
    display_name_temp: string;
    user_firstname_temp: string;
    user_lastname_temp: string;
    user_description_temp: string;
    user_level_temp: string;
    user_levels_temp: string;
  }

  interface WP_Term {
    term_id: number;
    name: string;
    slug: string;
    term_group: number;
    term_taxonomy_id: number;
    taxonomy: string;
    description: string;
    parent: number;
    count: number;
    filter: string;
  }

  // WordPress theme functions
  function get_post(identifier?: number | string | null): WP_Post | null;
  function get_posts(args?: any): WP_Post[];
  function get_user(identifier?: number | string | null): WP_User | null;
  function get_users(args?: any): WP_User[];
  function get_terms(args?: any): WP_Term[];
  function get_post_meta(post_id: number, key: string, single?: boolean): any;
  function add_post_meta(post_id: number, meta_key: string, meta_value: any, unique?: boolean): number | false;
  function update_post_meta(post_id: number, meta_key: string, meta_value: any, prev_value?: any): number | false;
  function delete_post_meta(post_id: number, meta_key: string, meta_value?: any): boolean;

  // WordPress hooks
  function add_action(hook: string, callback: Function, priority?: number, accepted_args?: number): void;
  function add_filter(hook: string, callback: Function, priority?: number, accepted_args?: number): void;
  function do_action(hook: string, ...args: any[]): void;
  function apply_filters(hook: string, value: any, ...args: any[]): any;

  // WordPress template functions
  function get_header(name?: string): void;
  function get_footer(name?: string): void;
  function get_sidebar(name?: string): void;
  function get_template_part(slug: string, name?: string, args?: any): void;

  // WordPress conditional functions
  function is_home(): boolean;
  function is_front_page(): boolean;
  function is_single(post?: string | number | WP_Post): boolean;
  function is_page(page?: string | number | WP_Post): boolean;
  function is_archive(): boolean;
  function is_search(): boolean;
  function is_404(): boolean;
  function is_admin(): boolean;
  function is_user_logged_in(): boolean;

  // WordPress URL functions
  function home_url(path?: string): string;
  function site_url(path?: string): string;
  function admin_url(path?: string): string;
  function content_url(path?: string): string;
  function includes_url(path?: string): string;
  function wp_upload_dir(): {
    path: string;
    url: string;
    subdir: string;
    basedir: string;
    baseurl: string;
    error: boolean | string;
  };

  // WordPress localization
  function __(text: string, domain?: string): string;
  function _e(text: string, domain?: string): void;
  function esc_html__(text: string, domain?: string): string;
  function esc_html_e(text: string, domain?: string): void;
  function esc_attr__(text: string, domain?: string): string;
  function esc_attr_e(text: string, domain?: string): void;

  // WordPress escaping functions
  function esc_html(text: string): string;
  function esc_attr(text: string): string;
  function esc_url(url: string): string;
  function esc_js(text: string): string;
  function esc_textarea(text: string): string;
  function wp_kses_post(content: string): string;

  // WordPress nonce functions
  function wp_create_nonce(action: string): string;
  function wp_verify_nonce(nonce: string, action: string): number | false;

  // WordPress AJAX
  function wp_ajax_url(): string;
  function wp_localize_script(handle: string, name: string, data: any): void;

  // WordPress database
  function wp_insert_post(postarr: any, wp_error?: boolean): number | WP_Error;
  function wp_update_post(postarr: any, wp_error?: boolean): number | WP_Error;
  function wp_delete_post(post_id: number, force_delete?: boolean): WP_Post | false | null;

  // WordPress error handling
  interface WP_Error {
    errors: { [key: string]: string[] };
    error_data: { [key: string]: any };
    add(code: string, message: string, data?: any): void;
    get_error_code(): string;
    get_error_message(code?: string): string;
    get_error_data(code?: string): any;
    has_errors(): boolean;
  }

  function is_wp_error(thing: any): thing is WP_Error;
  function wp_die(message?: string, title?: string, args?: any): never;

  // WordPress query
  interface WP_Query {
    posts: WP_Post[];
    post_count: number;
    found_posts: number;
    max_num_pages: number;
    is_home: boolean;
    is_front_page: boolean;
    is_single: boolean;
    is_page: boolean;
    is_archive: boolean;
    is_search: boolean;
    is_404: boolean;
    have_posts(): boolean;
    the_post(): void;
    rewind_posts(): void;
  }

  function WP_Query(args?: any): WP_Query;
  function have_posts(): boolean;
  function the_post(): void;
  function rewind_posts(): void;

  // WordPress body classes
  function body_class(classes?: string | string[]): string;
  function post_class(classes?: string | string[], post_id?: number): string;

  // WordPress navigation
  function wp_nav_menu(args?: any): void;
  function wp_list_pages(args?: any): void;
  function wp_list_categories(args?: any): void;

  // WordPress pagination
  function paginate_links(args?: any): string;
  function get_next_posts_link(label?: string, max_pages?: number): string | false;
  function get_previous_posts_link(label?: string): string | false;
  function next_posts_link(label?: string, max_pages?: number): void;
  function previous_posts_link(label?: string): void;

  // WordPress comments
  function comments_template(file?: string, separate_comments?: boolean): void;
  function wp_list_comments(args?: any): void;
  function comment_form(args?: any): void;
  function get_comments(args?: any): any[];

  // WordPress widgets
  function dynamic_sidebar(index: string | number): boolean;
  function is_active_sidebar(index: string | number): boolean;
  function register_sidebar(args?: any): void;
  function unregister_sidebar(id: string): void;

  // WordPress customizer
  function get_theme_mod(name: string, default_value?: any): any;
  function set_theme_mod(name: string, value: any): void;
  function remove_theme_mod(name: string): void;

  // WordPress theme support
  function add_theme_support(feature: string, args?: any): void;
  function current_theme_supports(feature: string, args?: any): boolean;
  function get_theme_support(feature: string): any;

  // WordPress menu
  function register_nav_menus(locations: { [key: string]: string }): void;
  function has_nav_menu(location: string): boolean;
  function wp_get_nav_menu_items(menu: string | number | object, args?: any): any[];

  // WordPress image functions
  function wp_get_attachment_image(attachment_id: number, size?: string | number[], icon?: boolean, attr?: any): string;
  function wp_get_attachment_image_src(attachment_id: number, size?: string | number[], icon?: boolean): any[] | false;
  function wp_get_attachment_url(attachment_id: number): string | false;
  function get_the_post_thumbnail_url(post_id?: number, size?: string | number[]): string | false;

  // WordPress date functions
  function get_the_date(format?: string, post?: number | WP_Post): string;
  function get_the_time(format?: string, post?: number | WP_Post): string;
  function get_the_modified_date(format?: string, post?: number | WP_Post): string;
  function get_the_modified_time(format?: string, post?: number | WP_Post): string;

  // WordPress author functions
  function get_the_author(meta?: string, post_id?: number): string;
  function get_the_author_meta(field: string, user_id?: number): string;
  function get_author_posts_url(author_id: number): string;

  // WordPress category functions
  function get_the_category(post_id?: number): WP_Term[];
  function get_the_category_list(separator?: string, parents?: string, post_id?: number): string;
  function get_category_link(category_id: number): string;

  // WordPress tag functions
  function get_the_tags(post_id?: number): WP_Term[];
  function get_the_tag_list(before?: string, separator?: string, after?: string, post_id?: number): string;
  function get_tag_link(tag_id: number): string;

  // WordPress link functions
  function get_permalink(post_id?: number): string;
  function get_the_permalink(post_id?: number): string;
  function get_edit_post_link(post_id?: number): string;
  function get_delete_post_link(post_id?: number, redirect_to?: string): string;

  // WordPress title functions
  function get_the_title(post_id?: number): string;
  function single_post_title(prefix?: string, display?: boolean): string;
  function single_cat_title(prefix?: string, display?: boolean): string;
  function single_tag_title(prefix?: string, display?: boolean): string;
  function single_term_title(prefix?: string, display?: boolean): string;

  // WordPress excerpt functions
  function get_the_excerpt(post_id?: number): string;
  function the_excerpt(): void;
  function wp_trim_words(text: string, num_words?: number, more?: string): string;

  // WordPress content functions
  function get_the_content(more_link_text?: string, strip_teaser?: boolean): string;
  function the_content(more_link_text?: string, strip_teaser?: boolean): void;
  function wpautop(pee: string, br?: boolean): string;

  // WordPress query variables
  const $wp_query: WP_Query;
  const $wp_rewrite: any;
  const $wp: any;
  const $wpdb: any;
  const $wp_theme: any;
  const $wp_version: string;
  const $wp_locale: any;
  const $wp_roles: any;
  const $wp_admin_bar: any;
  const $wp_customize: any;
  const $wp_embed: any;
  const $wp_http: any;
  const $wp_rewrite: any;
  const $wp_scripts: any;
  const $wp_styles: any;
  const $wp_taxonomies: any;
  const $wp_theme_directories: any;
  const $wp_themes: any;
  const $wp_user_roles: any;
  const $wp_user_search: any;
  const $wp_users_object: any;
  const $wp_version: string;
  const $wp_xmlrpc_server: any;
}

export {};
