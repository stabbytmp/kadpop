<section class="kadpop-relationships">
    <% if $Object.CurriculumCodes %>
        <h3>curriculum codes</h3>
        <ul><% loop $Object.CurriculumCodes %><li><strong>$Code</strong> — $Title</li><% end_loop %></ul>
    <% end_if %>

    <% if $Object.CourseCodes %>
        <h3>course codes</h3>
        <ul><% loop $Object.CourseCodes %><li><strong>$Code</strong> — $Title</li><% end_loop %></ul>
    <% end_if %>

    <% if $Object.Methods %>
        <h3>methods</h3>
        <ul><% loop $Object.Methods %><li>$Title</li><% end_loop %></ul>
    <% end_if %>

    <% if $Object.AssessmentCriteria %>
        <h3>assessment criteria</h3>
        <ul><% loop $Object.AssessmentCriteria %><li>$Title</li><% end_loop %></ul>
    <% end_if %>

    <% if $Object.Citations %>
        <h3>references</h3>
        <ul><% loop $Object.Citations %><li><% if $APACitation %>$APACitation<% else %>$Title<% end_if %></li><% end_loop %></ul>
    <% end_if %>
</section>
