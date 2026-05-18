<article class="kadpop-method">
    <% with $CurrentMethod %>
        <h1>$Title</h1>
        <% if $ShortDescription %><p class="intro">$ShortDescription</p><% end_if %>
        <% if $TeacherExplanation %><h2>teacher explanation</h2>$TeacherExplanation<% end_if %>
        <% if $StudentExplanation %><h2>student explanation</h2>$StudentExplanation<% end_if %>
        <% if $WhenToUse %><h2>when to use</h2>$WhenToUse<% end_if %>
        <% if $Procedure %><h2>procedure</h2>$Procedure<% end_if %>
        <% if $MethodExemplars %><h2>method exemplars</h2><% loop $MethodExemplars %><section><h3>$Title</h3>$ExampleContent</section><% end_loop %><% end_if %>
        <% include kadpop_relationships Object=$CurrentMethod %>
    <% end_with %>
</article>
