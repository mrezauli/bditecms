# BDIT CMS

The domain language for the examinee registration and examination workflow.

## Language

**Question**:
A prompt that an examinee answers during registration or examination, identified by a short label such as Q1.
_Avoid_: Prompt, item

**Answer**:
An option belonging to exactly one **Question** that an examinee selects during registration.
_Avoid_: Option, choice

**Division**:
A geographic region that contains multiple **Districts**. The top-level location grouping in the system.
_Avoid_: Region, zone

**District**:
A geographic subdivision belonging to exactly one **Division**. Districts are managed inline under their parent Division, like Answers under Questions.
_Avoid_: County, sub-region

**University**:
An academic institution belonging to exactly one **University Category**. Universities are managed inline under their parent University Category.
_Avoid_: College, institute

**University Category**:
A classification that groups multiple **Universities**. Universities are managed inline under their parent University Category.
_Avoid_: University type, institution type

**Site**:
A physical examination site belonging to exactly one **Division**. Sites are managed inline under their parent Division, like Districts and Answers.
_Avoid_: Centre, venue
