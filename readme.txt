=== Ecreate Calculators - Loan Calculator, Mortgage Calculator and BMI Calculator ===
Contributors: ecreateinfotech, gb071
Tags: loan calculator, mortgage calculator, bmi calculator, emi calculator, calculator
Requires at least: 5.9
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.txt

Loan, mortgage, ROI, savings, BMI and calorie calculators for any page. Add one with a shortcode, a block or an Elementor widget.

== Description ==

Add a loan calculator, a mortgage calculator, an ROI calculator, a BMI calculator, a calorie calculator or any of the others to your WordPress site, eleven in all, in whatever editor you already use. There is nothing to design and nothing to wire up: pick a calculator, set your currency and colours, and publish.

Most calculator plugins hand you a form builder and expect you to write the formula yourself. These are finished calculators that work the moment you place them: financial calculators for lenders, brokers and real estate sites, business calculators for agencies and shops, and health calculators for gyms, clinics and fitness blogs.

It works with or without a page builder. The shortcode runs in the classic editor, in widgets and in almost every page builder. There is a block for the WordPress editor and a widget for Elementor, and a template tag for theme files.

**You control how it looks and reads**

* Four style presets to start from, then any colour you like: accent, background, text, borders and the result panel.
* Four layouts: side by side, card, stacked and minimal.
* Text size, result size, spacing, corner radius and maximum width.
* Show or hide the sliders, the chart and the breakdown table.
* Your own wording for the field labels and the result.
* An optional button under the result, pointing anywhere you want.

**Made for any country**

* Any currency symbol or code, before or after the number.
* An optional currency dropdown, so visitors pick their own from 40 currencies and every figure reformats.
* Four number formats: 1,234,567.89 - 12,34,567.89 - 1.234.567,89 - 1 234 567,89.
* Your choice of decimal places.
* Metric or imperial units.

**Built to behave**

* The first result is worked out by PHP, so visitors see real numbers straight away, even before scripts load.
* A calculator fits the space it sits in, so it works in a narrow sidebar as well as a full width section.
* No account and no outside service. What your visitors type stays on your site.
* Site wide defaults on one settings page, and any single calculator can override them.

**The calculators**

Finance

* **Loan calculator** - monthly payment (EMI), total interest and total cost. Works as an auto loan, personal loan or home loan calculator, with starting values for each.
* **Mortgage calculator** - monthly payment from the price, the deposit and the rate, including property tax and insurance.
* **Savings and compound interest calculator** - what a starting amount and a monthly deposit grow into, compounded as often as you like.
* **Retirement calculator** - the pot at retirement, and the yearly income it would give.

Business

* **ROI calculator** - return on investment: the gain, the return and the return a year.
* **Profit margin and markup calculator** - profit, margin and markup from a cost and a price.
* **Freelance hourly rate calculator** - the rate that pays the income you want.
* **Tip calculator** - split a bill: the tip, the total and what each person pays.

Health

* **BMI calculator** - body mass index, the category and the healthy weight range for a height.
* **Calorie calculator** - daily calories (TDEE) to keep, lose or gain weight, using the Mifflin St Jeor equation.
* **Body fat calculator** - body fat percentage from a few measurements, using the US Navy method.

The health calculators work in metric or imperial, and can let visitors switch between the two.

**Need a calculator that is not here?**

We build custom calculators, quote forms and pricing tools. See the [plugin page](https://www.ecreateinfotech.com/plugins/ecreate-calculators?utm_source=wp-plugin&utm_medium=readme&utm_campaign=ecreate-calculators) or [contact us](https://www.ecreateinfotech.com/contact/?utm_source=wp-plugin&utm_medium=readme&utm_campaign=ecreate-calculators).

== Installation ==

1. In your WordPress admin, go to Plugins, then Add New, and search for Ecreate Calculators.
2. Click Install Now, then Activate.
3. Go to Calculators in the admin menu and set your currency, colours and wording. The preview on the left updates as you change them.
4. Add a calculator to a page with the Calculator block, the Elementor widget or the shortcode `[ecreate_calculator type="loan"]`.

== Frequently Asked Questions ==

= How do I add a loan calculator to WordPress? =

Paste `[ecreate_calculator type="loan"]` into any page, or add the Calculator block and pick Loan payment. It works out the monthly payment, the total interest and the total cost, and shows a chart.

= Can I add a mortgage calculator to Elementor? =

Yes. Drag the Calculator widget from the Ecreate section and choose Mortgage. It handles the deposit, the interest rate, the term and optional property tax and insurance. Elementor is optional: the shortcode and the block work on any theme without it.

= Is there a free BMI calculator for WordPress? =

This one. The BMI calculator shows the figure, the category and the healthy weight range for a height, in metric or imperial, and visitors can switch between the two.

= How do I add an ROI calculator to my website? =

Use `[ecreate_calculator type="roi"]`, or pick Return on investment in the block or the Elementor widget. Visitors enter what was invested, what it is worth now and for how long, and see the gain, the return and the return a year.

= Is there a calorie calculator for a gym or fitness site? =

Yes, `[ecreate_calculator type="calories"]`. It works out the daily calories needed to keep, lose or gain weight, also called TDEE, from age, sex, height, weight and activity. The BMI and body fat calculators sit well beside it.

= Can I use it as an auto loan calculator? =

Yes. The loan calculator has starting values for a car loan: add `preset_fields="car"` to the shortcode, or choose it in the block or the widget.

= Which calculators are included? =

Loan payment, mortgage, savings and compound interest, retirement, return on investment, profit margin and markup, freelance hourly rate, tip and bill split, BMI, daily calories and body fat.

= Do I need Elementor? =

No. Elementor is optional. The shortcode works in any editor, there is a block for the WordPress editor, and you can call `eccalc_calculator( 'loan' );` in a theme file. The Elementor widget appears only if you happen to have Elementor active.

= Can one calculator look different from the rest? =

Yes. The settings page sets the defaults for the whole site, and each calculator can override any of them. In the block and the Elementor widget the options are in the sidebar; in the shortcode they are attributes, for example `[ecreate_calculator type="loan" currency_symbol="EUR" preset="dark" layout="card"]`.

= Which currencies does it support? =

Any of them. You type the symbol or code you want, choose whether it goes before or after the number, and pick the number format and the number of decimal places that suit your country.

= Can visitors choose their own currency? =

Yes. Turn on the currency dropdown and a list of 40 currencies appears above the fields. Picking one changes the symbol, moves it to the side that currency uses and switches the number grouping, so a euro reads 1.234,56 EUR and a rupee reads 12,34,567. You choose which currency it starts on.

= Does it work with my theme? =

It should. The calculator brings its own styles, uses your chosen colours rather than the theme's, and adjusts to the width of the space it is placed in.

= Does it send my visitors' numbers anywhere? =

No. Everything is worked out in the visitor's browser and on your own server. Nothing is stored and nothing is sent to us or to any other service. The only outside request is on the settings page in your admin, which asks WordPress.org for the list of our other free plugins.

= Can I add a button under the result? =

Yes. Set the button text and link on the settings page for every calculator, or on a single calculator in the block, the widget or the shortcode.

= Can you build a calculator we need but you do not have? =

Yes, that is part of what we do. There is a contact link on the plugin's settings page.

== Screenshots ==

1. The settings page: a live preview on the left that works as you change the settings in the tabs on the right.
2. The mortgage calculator on a page, with sliders, a chart and the figures.
3. The savings calculator restyled, in euros, with the visitor currency dropdown and a button.
4. The body fat calculator, with the metric and imperial switch.
5. The Calculator block in the WordPress editor, with its options in the sidebar.
6. A calculator placed with Elementor.

== Changelog ==

= 1.1.0 =
* Clearer descriptions of each calculator, and new questions about the ROI, calorie and auto loan calculators.
* The plugin now links to its own page on our website.
* A link to leave a review on the settings page, shown only after you have saved your own settings.

= 1.0.0 =
* First release.
* Eleven calculators: loan, mortgage, savings, retirement, return on investment, profit margin, freelance rate, tip split, BMI, daily calories and body fat.
* Metric and imperial units on the health calculators, with an optional switch for visitors.
* Shortcode, WordPress block, Elementor widget and a template tag for themes.
* Settings page with style presets, colours, layouts, currency, number formats, wording and an optional button.
* Optional currency dropdown for visitors, covering 40 currencies.
* Live preview on the settings page.

== Upgrade Notice ==

= 1.1.0 =
Updated links and documentation. The calculators and your settings are unchanged.

= 1.0.0 =
First release.
