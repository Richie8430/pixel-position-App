<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
      <x-forms.input label="Title" name="title" placeholder="CEO"/>
      <x-forms.input label="Salary" name="salary" placeholder="$50000 USD"/>
      <x-forms.input label="Location" name="location" placeholder="Winter park, Florida"/>

      <x-forms.select label="Schedule" name="schedule">
        <option>Part time</option>
         <option >Full time</option>
      </x-forms.select>

      <x-forms.input label="URL" name="url" placeholder="https://acme.com/jobs/CEO-wanted"/>
      <x-forms.checkbox label="Featured (costs Extra)" name="featured"/>

      <x-forms.divider />

      <x-forms.input label="Tags (Comma separated)" name="tags" placeholder="developers, contents, Tech"/>

      <x-forms.button >Publish</x-forms.button>
    </x-forms.form>
</x-layout>
