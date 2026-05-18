<article class="kadpop-lesson-plan">
    <% with $CurrentLesson %>
        <h1>$Title</h1>
        <% if $Duration %><p><strong>duration:</strong> $Duration</p><% end_if %>
        <% if $LearningIntentions %><h2>learning intentions</h2>$LearningIntentions<% end_if %>
        <% if $SuccessCriteria %><h2>success criteria</h2>$SuccessCriteria<% end_if %>
        <% if $ActivatePriorKnowledge %><h2>activate prior knowledge</h2>$ActivatePriorKnowledge<% end_if %>
        <% if $ExplicitInstruction %><h2>explicit instruction</h2>$ExplicitInstruction<% end_if %>
        <% if $StudentActivity %><h2>student activity</h2>$StudentActivity<% end_if %>
        <% if $ReviewAndReflection %><h2>review and reflection</h2>$ReviewAndReflection<% end_if %>
        <% include kadpop_relationships Object=$CurrentLesson %>
    <% end_with %>
</article>
